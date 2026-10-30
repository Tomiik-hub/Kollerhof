<?php
declare(strict_types=1);

/**
 * functions.php
 * -----------------------------------------------------------------------------
 * Pomocné funkce: escapování výstupu, validace, sanitizace vstupů
 * a knihovna SVG ikon (Lucide styl, žádné emoji).
 * -----------------------------------------------------------------------------
 */

/**
 * Escapování výstupu do HTML. POUŽÍVEJ U KAŽDÉHO dynamického výpisu.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Bezpečné přečtení hodnoty z pole (např. $_POST) jako string.
 */
function post(string $key, string $default = ''): string
{
    $val = $_POST[$key] ?? $default;
    if (!is_string($val)) {
        return $default;
    }
    return $val;
}

/**
 * Sanitizace textového vstupu:
 *  - odstraní řídicí znaky a NULL bajty
 *  - ořeže bílé znaky
 *  - omezí délku (ochrana proti přetížení)
 */
function clean_text(string $value, int $maxLen = 1000): string
{
    // Odstraní řídicí znaky kromě tabulátoru a nového řádku
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    $value = trim($value);
    if (mb_strlen($value) > $maxLen) {
        $value = mb_substr($value, 0, $maxLen);
    }
    return $value;
}

/**
 * Jednořádkový vstup – navíc odstraní zalomení řádků.
 * Klíčové pro pole, která se mohou dostat do e-mailových hlaviček
 * (ochrana proti mail header injection).
 */
function clean_line(string $value, int $maxLen = 200): string
{
    $value = str_replace(["\r", "\n", "\t"], ' ', $value);
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    return clean_text($value, $maxLen);
}

/**
 * Validace e-mailu přes filter_var. Navíc kontrola, že neobsahuje
 * znaky pro injektáž hlaviček.
 */
function is_valid_email(string $email): bool
{
    if ($email === '' || mb_strlen($email) > 254) {
        return false;
    }
    if (preg_match('/[\r\n]/', $email)) {
        return false;
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validace telefonu – povolíme číslice, mezery, +, -, ( ), min. 6 číslic.
 */
function is_valid_phone(string $phone): bool
{
    if (preg_match('/[\r\n]/', $phone)) {
        return false;
    }
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return mb_strlen($digits) >= 6 && mb_strlen($digits) <= 20;
}

/**
 * Validace data ve formátu YYYY-MM-DD (z <input type="date">).
 * Vrátí DateTimeImmutable nebo null.
 */
function parse_date(string $value): ?DateTimeImmutable
{
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if ($d === false) {
        return null;
    }
    // Ověř, že po zpětném naformátování odpovídá (žádné 2024-13-40)
    if ($d->format('Y-m-d') !== $value) {
        return null;
    }
    return $d;
}

/**
 * Hash IP adresy pro případné ukládání (neukládáme IP v čitelné podobě).
 */
function ip_hash(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return hash('sha256', $ip . '|' . APP_SECRET);
}

/* =============================================================================
 * SVG IKONY – Lucide styl (lineární, jednotný vzhled). Žádná emoji.
 *
 * Použití v šablonách:   <?= icon('map-pin') ?>
 * Volitelně třída:       <?= icon('phone', 'icon icon--lg') ?>
 *
 * Všechny ikony: stroke="currentColor", stroke-width 1.8, bez výplně.
 * Velikost a barvu řídí CSS (.icon).
 * ========================================================================== */
function icon(string $name, string $class = 'icon', ?string $title = null): string
{
    // Vnitřek (paths) jednotlivých ikon – zdroj: Lucide (ISC licence).
    $paths = [
        'map-pin'      => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'         => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'calendar'     => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'bed-double'   => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M2 17h20"/><path d="M6 8v2"/><path d="M18 8v2"/>',
        'wifi'         => '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>',
        'car'          => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
        'trees'        => '<path d="M10 10v.2A3 3 0 0 1 8.9 16H5a3 3 0 0 1-1-5.8V10a3 3 0 0 1 6 0Z"/><path d="M7 16v6"/><path d="M13 19v3"/><path d="M12 19h8.3a1 1 0 0 0 .7-1.7L18 14h.3a1 1 0 0 0 .7-1.7L16 9h.2a1 1 0 0 0 .8-1.7L13 3l-1.4 1.5"/>',
        'mountain'     => '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/>',
        'utensils'     => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
        'waves'        => '<path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>',
        'chevron-right'=> '<path d="m9 18 6-6-6-6"/>',
        'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu'         => '<line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/>',
        'x'            => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'shield-check' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'clock'        => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'image'        => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
        'search'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'play-circle'  => '<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>',
        'play'         => '<polygon points="6 3 20 12 6 21 6 3"/>',
        'pause'        => '<path d="M8 5v14M16 5v14"/>',
        'send'         => '<path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/>',
        'globe'        => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'bike'         => '<circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/>',
        'snowflake'    => '<line x1="2" x2="22" y1="12" y2="12"/><line x1="12" x2="12" y1="2" y2="22"/><path d="m20 16-4-4 4-4"/><path d="m4 8 4 4-4 4"/><path d="m16 4-4 4-4-4"/><path d="m8 20 4-4 4 4"/>',
        'leaf'         => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
        'arrow-up'     => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
        'coffee'       => '<path d="M10 2v2"/><path d="M14 2v2"/><path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/><path d="M6 2v2"/>',
        'check'        => '<path d="M20 6 9 17l-5-5"/>',
        'facebook'     => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram'    => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        'building'     => '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        'camera'       => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
        'sparkles'     => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/><path d="M20 3v4"/><path d="M22 5h-4"/>',
        'key'          => '<path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4"/><path d="m21 2-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/>',
        'wine'         => '<path d="M8 22h8"/><path d="M7 10h10"/><path d="M12 15v7"/><path d="M12 15a5 5 0 0 0 5-5c0-2-.5-4-1-8H8c-.5 4-1 6-1 8a5 5 0 0 0 5 5Z"/>',
    ];

    $inner = $paths[$name] ?? $paths['mountain'];

    $titleTag = '';
    $aria = ' aria-hidden="true"';
    if ($title !== null && $title !== '') {
        $titleTag = '<title>' . e($title) . '</title>';
        $aria = ' role="img" aria-label="' . e($title) . '"';
    }

    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" '
        . 'stroke="currentColor" stroke-width="1.8" stroke-linecap="round" '
        . 'stroke-linejoin="round"' . $aria . '>' . $titleTag . $inner . '</svg>';
}

/**
 * Hover image cycling – obal se dvěma vrstvami obrázků.
 * $images: pole cest (první = výchozí). JS modul hoverGallery je rozhýbe;
 * bez JS / na mobilu / při reduced-motion zůstane jen první (žádný pohyb).
 * Vždy patří dovnitř média rámu s definovanou výškou (aspect-ratio).
 */
function hover_gallery(array $images, string $alt, int $w = 800, int $h = 600): string
{
    $images = array_values(array_filter($images, static fn($s) => is_string($s) && $s !== ''));
    if ($images === []) {
        return '';
    }
    $first = $images[0];
    $base = '<img class="hover-gallery__img hover-gallery__base" src="' . e($first) . '" alt="' . e($alt)
        . '" loading="lazy" width="' . $w . '" height="' . $h . '">';
    if (count($images) < 2) {
        return $base; // jedna fotka – není co střídat
    }
    $json = json_encode($images, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $top = '<img class="hover-gallery__img hover-gallery__top" src="' . e($first) . '" alt="" aria-hidden="true" loading="lazy">';
    return '<span class="hover-gallery" data-hover-gallery="' . e((string) $json) . '">' . $base . $top . '</span>';
}

/**
 * Chybová hláška pod polem formuláře (role=alert). Vrací prázdný řetězec bez chyby.
 * Sdílí booking-form.php i event-form.php.
 */
function field_error(array $errors, string $key): string
{
    if (empty($errors[$key])) {
        return '';
    }
    return '<span class="form__error" id="err-' . e($key) . '" role="alert">' . e($errors[$key]) . '</span>';
}

/**
 * ARIA atributy pro neplatné pole (aria-invalid + aria-describedby).
 */
function field_aria(array $errors, string $key): string
{
    if (empty($errors[$key])) {
        return '';
    }
    return ' aria-invalid="true" aria-describedby="err-' . e($key) . '"';
}
