<?php
declare(strict_types=1);

/**
 * booking-form.php
 * -----------------------------------------------------------------------------
 * Sdílená šablona poptávkového / rezervačního formuláře.
 * Používá se na index.php (sekce Kontakt) i na rezervace.php.
 *
 * Očekává proměnné (volitelné – mají bezpečné výchozí hodnoty):
 *     $errors, $old, $formStatus, $formMessage
 * Formulář vždy odesílá na rezervace.php (jediné místo zpracování).
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';

$errors      = $errors      ?? [];
$old         = $old         ?? [];
$formStatus  = $formStatus  ?? '';
$formMessage = $formMessage ?? '';

$ACCOMMODATION_TYPES = $ACCOMMODATION_TYPES ?? [
    'Jednolůžkový pokoj',
    'Dvoulůžkový pokoj',
    'Hotelový pokoj s přistýlkou',
    'Rodinný pokoj / apartmán',
    'Penzion Kollerhof',
    'Nejsem si jistý, poradit podle dostupnosti',
];

$ts = form_timestamp_signed();

// Only known room types may prefill a fresh inquiry. Failed submissions retain their values.
$requestedRoom = $_GET['room'] ?? null;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && is_string($requestedRoom)
    && in_array($requestedRoom, $ACCOMMODATION_TYPES, true) && empty($old['accommodation'])) {
    $old['accommodation'] = $requestedRoom;
}

// field_error() a field_aria() jsou v includes/functions.php (sdílí oba formuláře).
$ov = static fn(string $k): string => e($old[$k] ?? '');
?>
<form class="form" id="booking-form" action="rezervace.php#formular" method="post" novalidate data-validate>

    <?php if ($formStatus === 'success'): ?>
        <div class="form__banner form__banner--success" role="status">
            <?= icon('check', 'icon') ?>
            <p><?= e($formMessage) ?></p>
        </div>
    <?php elseif ($formStatus === 'error' && $formMessage !== ''): ?>
        <div class="form__banner form__banner--error" role="alert">
            <?= icon('shield-check', 'icon') ?>
            <p><?= e($formMessage) ?></p>
        </div>
    <?php endif; ?>

    <!-- Bezpečnostní pole -->
    <input type="hidden" name="form_type" value="accommodation">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="form_ts" value="<?= e($ts['ts']) ?>">
    <input type="hidden" name="form_sig" value="<?= e($ts['sig']) ?>">

    <!-- Honeypot: skryté pole pro boty. Lidé ho nevidí ani nevyplní. -->
    <div class="form__hp" aria-hidden="true">
        <label for="website">Nevyplňujte toto pole</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form__row">
        <div class="form__group">
            <label class="form__label" for="name">Jméno a příjmení <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="text" id="name" name="name" required
                   maxlength="120" autocomplete="name"
                   value="<?= $ov('name') ?>"<?= field_aria($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="email">E-mail <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="email" id="email" name="email" required
                   maxlength="180" autocomplete="email" inputmode="email"
                   value="<?= $ov('email') ?>"<?= field_aria($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="phone">Telefon <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="tel" id="phone" name="phone" required
                   maxlength="50" autocomplete="tel" inputmode="tel"
                   value="<?= $ov('phone') ?>"<?= field_aria($errors, 'phone') ?>>
            <?= field_error($errors, 'phone') ?>
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="arrival">Datum příjezdu <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="date" id="arrival" name="arrival" required
                   value="<?= $ov('arrival') ?>"<?= field_aria($errors, 'arrival') ?>>
            <?= field_error($errors, 'arrival') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="departure">Datum odjezdu <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="date" id="departure" name="departure" required
                   value="<?= $ov('departure') ?>"<?= field_aria($errors, 'departure') ?>>
            <?= field_error($errors, 'departure') ?>
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="guests">Počet osob <span class="req" aria-hidden="true">*</span></label>
            <?php $guestsVal = ($old['guests'] ?? '') !== '' ? e($old['guests']) : '2'; ?>
            <input class="form__input" type="number" id="guests" name="guests" required
                   min="1" max="40" step="1" inputmode="numeric"
                   value="<?= $guestsVal ?>"<?= field_aria($errors, 'guests') ?>>
            <?= field_error($errors, 'guests') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="accommodation">Typ ubytování <span class="req" aria-hidden="true">*</span></label>
            <select class="form__input form__select" id="accommodation" name="accommodation" required<?= field_aria($errors, 'accommodation') ?>>
                <option value="">— vyberte —</option>
                <?php foreach ($ACCOMMODATION_TYPES as $type): ?>
                    <option value="<?= e($type) ?>" <?= (($old['accommodation'] ?? '') === $type) ? 'selected' : '' ?>>
                        <?= e($type) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'accommodation') ?>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group">
            <label class="form__label" for="message">Zpráva</label>
            <textarea class="form__input form__textarea" id="message" name="message"
                      rows="4" maxlength="2000"
                      placeholder="Napište nám prosím vaše přání nebo dotazy."><?= $ov('message') ?></textarea>
            <?= field_error($errors, 'message') ?>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group form__group--check">
            <label class="form__check">
                <input type="checkbox" id="consent" name="consent" value="1" required
                       <?= field_aria($errors, 'consent') ?>>
                <span>Souhlasím se zpracováním osobních údajů za účelem vyřízení poptávky.
                    <span class="req" aria-hidden="true">*</span></span>
            </label>
            <?= field_error($errors, 'consent') ?>
        </div>
    </div>

    <button class="btn btn--primary form__submit" type="submit">
        <?= icon('send', 'icon') ?>
        <span>Odeslat poptávku</span>
    </button>

    <p class="form__note">Pole označená <span class="req" aria-hidden="true">*</span> jsou povinná.
        Po odeslání vás budeme kontaktovat s potvrzením dostupnosti.</p>
</form>
