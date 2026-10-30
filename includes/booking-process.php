<?php
declare(strict_types=1);

/**
 * booking-process.php
 * -----------------------------------------------------------------------------
 * Zpracování poptávkových formulářů (ubytování i akce) – jediné místo POST.
 * Připoj na začátku rezervace.php PO security.php.
 *
 * Po doběhnutí jsou k dispozici (namespacované podle formuláře):
 *   $errorsAcc/$oldAcc/$statusAcc/$msgAcc      – formulář ubytování
 *   $errorsEvent/$oldEvent/$statusEvent/$msgEvent – formulář akce
 *   $submittedForm  string – '', 'accommodation' nebo 'event' (kam scrollovat)
 *
 * Bezpečnost (CSRF, honeypot, časová kontrola, rate limit) běží JEDNOU bez ohledu
 * na typ formuláře. Validace a sanitizace se liší podle form_type.
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/mailer.php';

// Whitelisty (nikdy nevěříme vstupu)
$ACCOMMODATION_TYPES = [
    'Jednolůžkový pokoj',
    'Dvoulůžkový pokoj',
    'Hotelový pokoj s přistýlkou',
    'Rodinný pokoj / apartmán',
    'Penzion Kollerhof',
    'Nejsem si jistý, poradit podle dostupnosti',
];
$EVENT_TYPES   = ['Firemní akce', 'Workshop / školení', 'Oslava', 'Svatba', 'Jiné'];
$EVENT_CATERING = ['Káva / občerstvení', 'Oběd', 'Večeře', 'Celodenní zajištění', 'Zatím nevím'];
$EVENT_NEEDACC = ['Ano', 'Ne', 'Zatím nevím'];

// Namespacované výsledky – ten druhý formulář zůstane prázdný (nic nezobrazí)
$errorsAcc = $oldAcc = []; $statusAcc = ''; $msgAcc = '';
$errorsEvent = $oldEvent = []; $statusEvent = ''; $msgEvent = '';
$submittedForm = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    $submittedForm = in_array(post('form_type'), ['accommodation', 'event'], true)
        ? post('form_type') : 'accommodation';

    // Reference na aktivní namespace – sdílíme logiku, plníme jen odeslaný formulář
    if ($submittedForm === 'event') {
        $errors = &$errorsEvent; $old = &$oldEvent; $formStatus = &$statusEvent; $formMessage = &$msgEvent;
    } else {
        $errors = &$errorsAcc; $old = &$oldAcc; $formStatus = &$statusAcc; $formMessage = &$msgAcc;
    }

    /* -- 0) Honeypot -- */
    if (post('website') !== '') {
        $formStatus  = 'success';
        $formMessage = 'Děkujeme, vaši poptávku jsme přijali.';
    } else {
        /* -- 1) CSRF -- */
        if (!csrf_verify($_POST['csrf_token'] ?? null)) {
            $formStatus  = 'error';
            $formMessage = 'Platnost formuláře vypršela. Načtěte prosím stránku znovu a zkuste to znovu.';
        }
        /* -- 2) Časová kontrola (HMAC) -- */
        if ($formStatus === '') {
            $reason = '';
            if (!form_timestamp_valid($_POST['form_ts'] ?? null, $_POST['form_sig'] ?? null, $reason)) {
                $formStatus  = 'error';
                $formMessage = $reason === 'too_fast'
                    ? 'Formulář byl odeslán příliš rychle. Zkuste to prosím znovu.'
                    : 'Platnost formuláře vypršela. Načtěte prosím stránku znovu.';
            }
        }
        /* -- 3) Rate limiting -- */
        if ($formStatus === '') {
            $reason = '';
            if (!rate_limit_check($reason)) {
                $formStatus  = 'error';
                $formMessage = 'Odesíláte poptávky příliš často. Zkuste to prosím za chvíli.';
            }
        }

        /* -- 4) Validace a odeslání podle typu formuláře -- */
        if ($formStatus === '' && $submittedForm === 'event') {

            $name    = clean_line(post('name'), 120);
            $company = clean_line(post('company'), 160);
            $email   = clean_line(post('email'), 180);
            $phone   = clean_line(post('phone'), 50);
            $etype   = clean_line(post('event_type'), 60);
            $term    = clean_line(post('term'), 120);
            $guestsRaw = clean_line(post('guests'), 4);
            $needAcc = clean_line(post('needs_accommodation'), 40);
            $catering = clean_line(post('catering'), 60);
            $program = clean_text(post('program'), 2000);
            $message = clean_text(post('message'), 2000);
            $consent = isset($_POST['consent']);

            $old = [
                'name' => $name, 'company' => $company, 'email' => $email, 'phone' => $phone,
                'event_type' => $etype, 'term' => $term, 'guests' => $guestsRaw,
                'needs_accommodation' => $needAcc, 'catering' => $catering,
                'program' => $program, 'message' => $message,
            ];

            if ($name === '') { $errors['name'] = 'Vyplňte prosím jméno a příjmení.'; }
            elseif (mb_strlen($name) < 2) { $errors['name'] = 'Jméno je příliš krátké.'; }

            if ($email === '') { $errors['email'] = 'Vyplňte prosím e-mail.'; }
            elseif (!is_valid_email($email)) { $errors['email'] = 'Zadejte prosím platný e-mail.'; }

            if ($phone === '') { $errors['phone'] = 'Vyplňte prosím telefon.'; }
            elseif (!is_valid_phone($phone)) { $errors['phone'] = 'Zadejte prosím platné telefonní číslo.'; }

            if ($etype === '' || !in_array($etype, $EVENT_TYPES, true)) {
                $errors['event_type'] = 'Vyberte prosím typ akce.';
            }

            $guests = ctype_digit($guestsRaw) ? (int) $guestsRaw : 0;
            if ($guests < 1) { $errors['guests'] = 'Zadejte prosím předpokládaný počet osob.'; }
            elseif ($guests > 500) { $errors['guests'] = 'Pro velmi velké akce nás prosím kontaktujte telefonicky.'; }

            if ($needAcc === '' || !in_array($needAcc, $EVENT_NEEDACC, true)) {
                $errors['needs_accommodation'] = 'Vyberte prosím, zda potřebujete ubytování.';
            }
            if ($catering === '' || !in_array($catering, $EVENT_CATERING, true)) {
                $errors['catering'] = 'Vyberte prosím rozsah stravování.';
            }
            if (!$consent) {
                $errors['consent'] = 'Pro odeslání je nutný souhlas se zpracováním osobních údajů.';
            }

            if (empty($errors)) {
                $result = send_inquiry([
                    'name' => $name, 'company' => $company, 'email' => $email, 'phone' => $phone,
                    'event_type' => $etype, 'term' => $term, 'guests' => (string) $guests,
                    'needs_accommodation' => $needAcc, 'catering' => $catering,
                    'program' => $program, 'message' => $message,
                ], 'event');
                rate_limit_register();
                if ($result['ok']) {
                    $formStatus = 'success'; $formMessage = $result['message'];
                    $old = []; unset($_SESSION['csrf_token']);
                } else {
                    $formStatus = 'error'; $formMessage = $result['message'];
                }
            } else {
                $formStatus = 'error'; $formMessage = 'Zkontrolujte prosím zvýrazněná pole.';
            }

        } elseif ($formStatus === '') {

            /* --- Ubytování --- */
            $name          = clean_line(post('name'), 120);
            $email         = clean_line(post('email'), 180);
            $phone         = clean_line(post('phone'), 50);
            $arrivalRaw    = clean_line(post('arrival'), 10);
            $departureRaw  = clean_line(post('departure'), 10);
            $guestsRaw     = clean_line(post('guests'), 3);
            $accommodation = clean_line(post('accommodation'), 80);
            $message       = clean_text(post('message'), 2000);
            $consent       = isset($_POST['consent']);

            $old = [
                'name' => $name, 'email' => $email, 'phone' => $phone,
                'arrival' => $arrivalRaw, 'departure' => $departureRaw,
                'guests' => $guestsRaw, 'accommodation' => $accommodation, 'message' => $message,
            ];

            if ($name === '') { $errors['name'] = 'Vyplňte prosím jméno a příjmení.'; }
            elseif (mb_strlen($name) < 2) { $errors['name'] = 'Jméno je příliš krátké.'; }

            if ($email === '') { $errors['email'] = 'Vyplňte prosím e-mail.'; }
            elseif (!is_valid_email($email)) { $errors['email'] = 'Zadejte prosím platný e-mail.'; }

            if ($phone === '') { $errors['phone'] = 'Vyplňte prosím telefon.'; }
            elseif (!is_valid_phone($phone)) { $errors['phone'] = 'Zadejte prosím platné telefonní číslo.'; }

            $arrival   = parse_date($arrivalRaw);
            $departure = parse_date($departureRaw);
            if ($arrivalRaw === '') { $errors['arrival'] = 'Vyberte prosím datum příjezdu.'; }
            elseif ($arrival === null) { $errors['arrival'] = 'Neplatné datum příjezdu.'; }
            if ($departureRaw === '') { $errors['departure'] = 'Vyberte prosím datum odjezdu.'; }
            elseif ($departure === null) { $errors['departure'] = 'Neplatné datum odjezdu.'; }
            if ($arrival !== null && $departure !== null && $departure <= $arrival) {
                $errors['departure'] = 'Datum odjezdu musí být po datu příjezdu.';
            }

            $guests = ctype_digit($guestsRaw) ? (int) $guestsRaw : 0;
            if ($guests < 1) { $errors['guests'] = 'Zadejte prosím počet osob (alespoň 1).'; }
            elseif ($guests > 40) { $errors['guests'] = 'Pro větší skupinu nás prosím kontaktujte telefonicky.'; }

            if ($accommodation === '' || !in_array($accommodation, $ACCOMMODATION_TYPES, true)) {
                $errors['accommodation'] = 'Vyberte prosím typ ubytování.';
            }
            if (!$consent) {
                $errors['consent'] = 'Pro odeslání je nutný souhlas se zpracováním osobních údajů.';
            }

            if (empty($errors)) {
                $result = send_inquiry([
                    'name' => $name, 'email' => $email, 'phone' => $phone,
                    'arrival' => $arrivalRaw, 'departure' => $departureRaw,
                    'guests' => (string) $guests, 'accommodation' => $accommodation, 'message' => $message,
                ], 'accommodation');
                rate_limit_register();
                if ($result['ok']) {
                    $formStatus = 'success'; $formMessage = $result['message'];
                    $old = []; unset($_SESSION['csrf_token']);
                } else {
                    $formStatus = 'error'; $formMessage = $result['message'];
                }
            } else {
                $formStatus = 'error'; $formMessage = 'Zkontrolujte prosím zvýrazněná pole.';
            }
        }
    }

    unset($errors, $old, $formStatus, $formMessage); // odpoj reference
}
