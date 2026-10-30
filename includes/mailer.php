<?php
declare(strict_types=1);

/**
 * mailer.php
 * -----------------------------------------------------------------------------
 * Odeslání e-mailu z rezervačního formuláře přes PHPMailer + SMTP.
 *
 * INSTALACE PHPMaileru (doporučeno přes Composer):
 *     composer require phpmailer/phpmailer
 * a do tohoto projektu přidej:  vendor/autoload.php
 *
 * Pokud Composer nepoužíváš, stáhni PHPMailer ručně a uprav require níže
 * (viz blok "Načtení PHPMaileru").
 *
 * SMTP ÚDAJE se NIKDY nepíší sem – načítají se z .env (přes config()):
 *     SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_SECURE
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/* -----------------------------------------------------------------------------
 * Načtení PHPMaileru
 * -------------------------------------------------------------------------- */
$__autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($__autoload)) {
    require_once $__autoload;
}

/**
 * Zapíše poptávku do logu (záloha, pokud e-mail selže nebo PHPMailer chybí).
 * Logujeme do serverového logu, NIKDY ne na stránku.
 */
function log_inquiry(array $data): void
{
    $logDir = dirname(__DIR__) . '/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0750, true);
    }
    $line = '[' . date('Y-m-d H:i:s') . '] '
        . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        . PHP_EOL;
    @file_put_contents($logDir . '/inquiries.log', $line, FILE_APPEND | LOCK_EX);
}

/**
 * Odešle poptávku e-mailem.
 *
 * @param array $data validovaná a očištěná data z formuláře
 * @return array{ok: bool, message: string}
 */
function send_inquiry(array $data, string $type = 'accommodation'): array
{
    $isEvent = ($type === 'event');
    $subject = $isEvent
        ? 'Poptávka akce – Hotel Kollerhof'
        : 'Poptávka ubytování – Hotel Kollerhof';

    // Sestavení čitelného textového těla (prostý text -> žádné HTML/XSS v e-mailu).
    if ($isEvent) {
        $lines = [
            $subject,
            str_repeat('-', 48),
            'Jméno:            ' . ($data['name'] ?? ''),
            'Firma:            ' . (($data['company'] ?? '') !== '' ? $data['company'] : '(neuvedeno)'),
            'E-mail:           ' . ($data['email'] ?? ''),
            'Telefon:          ' . ($data['phone'] ?? ''),
            'Typ akce:         ' . ($data['event_type'] ?? ''),
            'Termín:           ' . (($data['term'] ?? '') !== '' ? $data['term'] : '(neuvedeno)'),
            'Počet osob:       ' . ($data['guests'] ?? ''),
            'Ubytování:        ' . ($data['needs_accommodation'] ?? ''),
            'Stravování:       ' . ($data['catering'] ?? ''),
            str_repeat('-', 48),
            'Program / technické požadavky:',
            ($data['program'] ?? '') !== '' ? $data['program'] : '(neuvedeno)',
            str_repeat('-', 48),
            'Zpráva:',
            ($data['message'] ?? '') !== '' ? $data['message'] : '(bez zprávy)',
            str_repeat('-', 48),
            'Souhlas se zpracováním osobních údajů: ano',
            'Odesláno:         ' . date('Y-m-d H:i:s'),
        ];
        $logData = [
            'type' => 'event', 'name' => $data['name'] ?? '', 'company' => $data['company'] ?? '',
            'email' => $data['email'] ?? '', 'phone' => $data['phone'] ?? '',
            'event_type' => $data['event_type'] ?? '', 'term' => $data['term'] ?? '',
            'guests' => $data['guests'] ?? '', 'needs_accommodation' => $data['needs_accommodation'] ?? '',
            'catering' => $data['catering'] ?? '', 'ip_hash' => ip_hash(),
        ];
    } else {
        $lines = [
            $subject,
            str_repeat('-', 48),
            'Jméno:            ' . ($data['name'] ?? ''),
            'E-mail:           ' . ($data['email'] ?? ''),
            'Telefon:          ' . ($data['phone'] ?? ''),
            'Příjezd:          ' . ($data['arrival'] ?? ''),
            'Odjezd:           ' . ($data['departure'] ?? ''),
            'Počet osob:       ' . ($data['guests'] ?? ''),
            'Typ ubytování:    ' . ($data['accommodation'] ?? ''),
            str_repeat('-', 48),
            'Zpráva:',
            ($data['message'] ?? '') !== '' ? $data['message'] : '(bez zprávy)',
            str_repeat('-', 48),
            'Souhlas se zpracováním osobních údajů: ano',
            'Odesláno:         ' . date('Y-m-d H:i:s'),
        ];
        $logData = [
            'type' => 'accommodation', 'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '', 'phone' => $data['phone'] ?? '',
            'arrival' => $data['arrival'] ?? '', 'departure' => $data['departure'] ?? '',
            'guests' => $data['guests'] ?? '', 'accommodation' => $data['accommodation'] ?? '',
            'ip_hash' => ip_hash(),
        ];
    }
    $body = implode("\n", $lines);

    // Vždy si poptávku zaloguj (záloha)
    log_inquiry($logData);

    /* -------------------------------------------------------------------------
     * Pokud PHPMailer NENÍ k dispozici, neodesíláme nezabezpečeně.
     * Poptávka je zalogovaná. Doplň SMTP a PHPMailer pro reálné odesílání.
     * ---------------------------------------------------------------------- */
    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        error_log('Kollerhof: PHPMailer není nainstalovaný. Poptávka pouze zalogována.');
        // Z pohledu uživatele bereme jako úspěch (poptávka je bezpečně uložena),
        // ale provozovatel ji najde v logs/inquiries.log dokud nedoplní SMTP.
        return [
            'ok'      => true,
            'message' => 'Děkujeme, vaši poptávku jsme přijali. Brzy se vám ozveme.',
        ];
    }

    /* -------------------------------------------------------------------------
     * Odeslání přes SMTP
     * ---------------------------------------------------------------------- */
    $host   = config('SMTP_HOST');
    $port   = (int) config('SMTP_PORT', '465');
    $user   = config('SMTP_USER');
    $pass   = config('SMTP_PASS');
    $secure = config('SMTP_SECURE', $port === 587 ? 'tls' : 'ssl'); // 'ssl' (465) / 'tls' (587)

    if ($host === '' || $user === '' || $pass === '') {
        error_log('Kollerhof: chybí SMTP konfigurace v .env. Poptávka pouze zalogována.');
        return [
            'ok'      => true,
            'message' => 'Děkujeme, vaši poptávku jsme přijali. Brzy se vám ozveme.',
        ];
    }

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $user;
        $mail->Password   = $pass;
        $mail->Port       = $port;
        $mail->CharSet    = 'UTF-8';
        $mail->Encoding   = 'base64';

        if ($secure === 'tls') {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        }

        // Odesílatel = ověřená adresa hotelu (NE adresa z formuláře!)
        // tím bráníme spoofingu a problémům s SPF/DKIM.
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress(MAIL_TO);

        // Reply-To = e-mail hosta (bezpečně, PHPMailer hodnotu ošetří)
        $replyEmail = $data['email'] ?? '';
        if (is_valid_email($replyEmail)) {
            $mail->addReplyTo($replyEmail, $data['name'] ?? '');
        }

        $mail->Subject = $subject;
        $mail->isHTML(false);
        $mail->Body    = $body;

        $mail->send();

        return [
            'ok'      => true,
            'message' => 'Děkujeme, vaši poptávku jsme úspěšně odeslali. Brzy se vám ozveme.',
        ];
    } catch (\Throwable $ex) {
        // Chybu logujeme, ale uživateli nezobrazujeme technické detaily.
        error_log('Kollerhof mailer error: ' . $ex->getMessage());
        return [
            'ok'      => false,
            'message' => 'Poptávku se nepodařilo odeslat e-mailem. Zkuste to prosím znovu, '
                . 'nebo nás kontaktujte telefonicky.',
        ];
    }
}
