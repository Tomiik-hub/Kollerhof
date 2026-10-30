<?php
declare(strict_types=1);

/**
 * security.php
 * -----------------------------------------------------------------------------
 * Bezpečnostní vrstva webu:
 *   - bezpečně nastavená session
 *   - CSRF token
 *   - bezpečnostní HTTP hlavičky + Content Security Policy
 *   - jednoduchý rate limiting (session-based)
 *   - HMAC podpis časového razítka formuláře (ochrana proti botům)
 *
 * Tento soubor připoj na začátek každé stránky HNED po config.php
 * a PŘED jakýmkoli výstupem (hlavičky musí jít před HTML).
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';

/* -----------------------------------------------------------------------------
 * 1) Bezpečná session
 *
 *  - httponly: cookie není dostupná z JavaScriptu (ochrana proti XSS krádeži)
 *  - samesite Strict: ochrana proti CSRF přes cizí weby
 *  - secure: cookie se posílá jen přes HTTPS
 *
 *  POZNÁMKA K LOKÁLNÍMU VÝVOJI:
 *  'secure' => true vyžaduje HTTPS. Na localhostu bez HTTPS by se session
 *  nemusela uložit. Proto níže zapínáme 'secure' jen pokud běžíme přes HTTPS.
 *  V PRODUKCI vždy běž přes HTTPS, takže 'secure' bude automaticky true.
 * -------------------------------------------------------------------------- */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['SERVER_PORT'] ?? '') === '443') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps, // V produkci (HTTPS) bude true. Pro vynucení nastav natvrdo true.
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_name('KOLLERHOF_SID');
    session_start();

    // Periodická regenerace ID session jako ochrana proti session fixation
    if (!isset($_SESSION['created_at'])) {
        $_SESSION['created_at'] = time();
    } elseif (time() - (int) $_SESSION['created_at'] > 1800) { // 30 min
        session_regenerate_id(true);
        $_SESSION['created_at'] = time();
    }
}

/* -----------------------------------------------------------------------------
 * 2) Bezpečnostní HTTP hlavičky + CSP
 *
 *  CSP je nastavená realisticky pro tento web:
 *   - skripty pouze z vlastního webu (script-src 'self') -> žádný inline JS
 *   - styly z vlastního webu + Google Fonts CSS (style-src)
 *   - fonty z vlastního webu + Google Fonts
 *   - obrázky z vlastního webu + data: (pro inline SVG/placeholdery)
 *   - video pouze z vlastního webu
 *   - formuláře jen na vlastní web
 *
 *  Pokud přejdeš na lokální fonty, odeber povolení fonts.googleapis.com
 *  a fonts.gstatic.com a CSP tím ještě zpřísníš.
 * -------------------------------------------------------------------------- */
function send_security_headers(): void
{
    // Zabrání vkládání webu do <iframe> na cizích doménách (clickjacking)
    header('X-Frame-Options: SAMEORIGIN');

    // Zabrání hádání MIME typu (MIME sniffing)
    header('X-Content-Type-Options: nosniff');

    // Omezí odesílání referreru
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Vypne nepotřebná oprávnění prohlížeče
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), interest-cohort=()');

    // Content Security Policy
    $csp = implode('; ', [
        "default-src 'self'",
        "img-src 'self' data:",
        "media-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
        "font-src 'self' https://fonts.gstatic.com",
        "connect-src 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
        "base-uri 'self'",
        "object-src 'none'",
    ]);
    header("Content-Security-Policy: $csp");

    // HSTS dává smysl pouze přes HTTPS. V produkci na HTTPS odkomentuj:
    // header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

/* -----------------------------------------------------------------------------
 * 3) CSRF token
 * -------------------------------------------------------------------------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool
{
    if (!is_string($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/* -----------------------------------------------------------------------------
 * 4) HMAC podpis časového razítka formuláře
 *
 *  Do formuláře vložíme čas vykreslení + jeho podpis. Při odeslání ověříme
 *  podpis (nelze podvrhnout) a zkontrolujeme, že:
 *    - formulář nebyl odeslán dřív než za MIN_FORM_SECONDS (ochrana proti botům)
 *    - formulář není starší než MAX_FORM_SECONDS (ochrana proti replay)
 * -------------------------------------------------------------------------- */
const MIN_FORM_SECONDS = 3;     // nejde odeslat dřív než za 3 s
const MAX_FORM_SECONDS = 7200;  // platnost max 2 hodiny

function form_timestamp_signed(): array
{
    $ts = (string) time();
    $sig = hash_hmac('sha256', $ts, APP_SECRET);
    return ['ts' => $ts, 'sig' => $sig];
}

function form_timestamp_valid(?string $ts, ?string $sig, string &$reason = ''): bool
{
    if (!is_string($ts) || !is_string($sig) || $ts === '' || $sig === '') {
        $reason = 'missing';
        return false;
    }

    $expected = hash_hmac('sha256', $ts, APP_SECRET);
    if (!hash_equals($expected, $sig)) {
        $reason = 'bad_signature';
        return false;
    }

    $elapsed = time() - (int) $ts;
    if ($elapsed < MIN_FORM_SECONDS) {
        $reason = 'too_fast';
        return false;
    }
    if ($elapsed > MAX_FORM_SECONDS) {
        $reason = 'expired';
        return false;
    }

    return true;
}

/* -----------------------------------------------------------------------------
 * 5) Jednoduchý rate limiting (session-based)
 *
 *  - minimální odstup mezi odesláními
 *  - maximální počet odeslání za časové okno
 *
 *  Pro robustnější řešení napříč více session/servery lze později nasadit
 *  úložiště podle IP (např. databáze nebo Redis). Pro tento web je session
 *  spolu s honeypotem a časovou kontrolou dostatečnou ochranou.
 * -------------------------------------------------------------------------- */
const RL_MIN_INTERVAL = 20;   // sekund mezi dvěma odesláními
const RL_MAX_PER_HOUR = 5;    // max odeslání za hodinu

function rate_limit_check(string &$reason = ''): bool
{
    $now = time();

    $last = (int) ($_SESSION['rl_last'] ?? 0);
    if ($last > 0 && ($now - $last) < RL_MIN_INTERVAL) {
        $reason = 'too_frequent';
        return false;
    }

    $history = $_SESSION['rl_history'] ?? [];
    if (!is_array($history)) {
        $history = [];
    }

    // Ponech jen záznamy z poslední hodiny
    $history = array_filter($history, static fn($t) => ($now - (int) $t) < 3600);

    if (count($history) >= RL_MAX_PER_HOUR) {
        $reason = 'hourly_limit';
        return false;
    }

    return true;
}

function rate_limit_register(): void
{
    $now = time();
    $_SESSION['rl_last'] = $now;
    $history = $_SESSION['rl_history'] ?? [];
    if (!is_array($history)) {
        $history = [];
    }
    $history[] = $now;
    $_SESSION['rl_history'] = $history;
}

/* -----------------------------------------------------------------------------
 * Inicializace – zavolá se automaticky při připojení tohoto souboru
 * -------------------------------------------------------------------------- */
start_secure_session();
send_security_headers();
