<?php
declare(strict_types=1);

/**
 * config.php
 * -----------------------------------------------------------------------------
 * Centrální konfigurace webu Hotel Kollerhof.
 *
 * Citlivé údaje (SMTP, hesla) se NIKDY nepíší přímo sem.
 * Načítají se ze souboru .env v kořeni projektu, který je chráněný
 * přes .htaccess a nesmí být verzovaný v Gitu.
 *
 * Pro nasazení:
 *   1) zkopíruj .env.example -> .env
 *   2) doplň reálné SMTP údaje
 *   3) v produkci nastav APP_ENV=production
 * -----------------------------------------------------------------------------
 */

/**
 * Velmi jednoduchý parser .env souboru (bez externích závislostí).
 * Hodnoty se ukládají do $_ENV a getenv() je nepoužíváme přímo,
 * abychom je drželi mimo náhodné výpisy.
 */
function load_env(string $path): array
{
    $vars = [];

    if (!is_file($path) || !is_readable($path)) {
        return $vars;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return $vars;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        // Komentáře a prázdné řádky přeskoč
        if ($line === '' || $line[0] === '#') {
            continue;
        }

        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }

        $key = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));

        // Odstranění případných uvozovek kolem hodnoty
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        if ($key !== '') {
            $vars[$key] = $value;
        }
    }

    return $vars;
}

/**
 * Bezpečné získání konfigurační hodnoty s výchozí hodnotou.
 */
function config(string $key, string $default = ''): string
{
    static $env = null;

    if ($env === null) {
        // .env hledáme v kořeni projektu (o úroveň výš než /includes)
        $env = load_env(dirname(__DIR__) . '/.env');
    }

    if (array_key_exists($key, $env) && $env[$key] !== '') {
        return $env[$key];
    }

    return $default;
}

/* -----------------------------------------------------------------------------
 * Základní nastavení prostředí
 * -------------------------------------------------------------------------- */

// 'production' nebo 'development'
define('APP_ENV', config('APP_ENV', 'production'));

// Secret klíč pro podpisy (HMAC) – v .env vygeneruj náhodný dlouhý řetězec.
// Pokud chybí, vytvoří se dočasný (méně bezpečné – nastav APP_SECRET v .env).
define('APP_SECRET', config('APP_SECRET', 'CHANGE-ME-IN-ENV-' . __DIR__));

// Kontaktní / cílové e-maily
define('MAIL_TO', config('MAIL_TO', 'hotelkollerhof@hotelkollerhof.com'));
define('MAIL_FROM', config('MAIL_FROM', 'hotelkollerhof@hotelkollerhof.com'));
define('MAIL_FROM_NAME', config('MAIL_FROM_NAME', 'Hotel Kollerhof'));

/* -----------------------------------------------------------------------------
 * Reportování chyb podle prostředí
 *  - v produkci NIKDY nezobrazovat chyby na stránku, jen logovat
 * -------------------------------------------------------------------------- */
if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL);
    ini_set('log_errors', '1');
    ini_set('error_log', dirname(__DIR__) . '/logs/php-error.log');
} else {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}
