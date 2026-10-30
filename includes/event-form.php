<?php
declare(strict_types=1);

/**
 * event-form.php
 * -----------------------------------------------------------------------------
 * Šablona poptávkového formuláře pro akce (firemní akce, oslavy, svatby).
 * Posílá na rezervace.php#formular-akce s hidden form_type=event.
 * Sdílí CSRF token s formulářem ubytování; má vlastní honeypot a form_ts/sig.
 *
 * Očekává (volitelné, bezpečné výchozí): $errors, $old, $formStatus, $formMessage
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';

$errors      = $errors      ?? [];
$old         = $old         ?? [];
$formStatus  = $formStatus  ?? '';
$formMessage = $formMessage ?? '';

$EVENT_TYPES    = $EVENT_TYPES    ?? ['Firemní akce', 'Workshop / školení', 'Oslava', 'Svatba', 'Jiné'];
$EVENT_CATERING = $EVENT_CATERING ?? ['Káva / občerstvení', 'Oběd', 'Večeře', 'Celodenní zajištění', 'Zatím nevím'];
$EVENT_NEEDACC  = $EVENT_NEEDACC  ?? ['Ano', 'Ne', 'Zatím nevím'];

$ts = form_timestamp_signed();
$ev = static fn(string $k): string => e($old[$k] ?? '');
?>
<form class="form" id="event-form" action="rezervace.php#formular-akce" method="post" novalidate data-validate>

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

    <input type="hidden" name="form_type" value="event">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="form_ts" value="<?= e($ts['ts']) ?>">
    <input type="hidden" name="form_sig" value="<?= e($ts['sig']) ?>">

    <div class="form__hp" aria-hidden="true">
        <label for="ev-website">Nevyplňujte toto pole</label>
        <input type="text" id="ev-website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="ev-name">Jméno a příjmení <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="text" id="ev-name" name="name" required maxlength="120"
                   autocomplete="name" value="<?= $ev('name') ?>"<?= field_aria($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="ev-company">Firma / organizace</label>
            <input class="form__input" type="text" id="ev-company" name="company" maxlength="160"
                   autocomplete="organization" value="<?= $ev('company') ?>">
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="ev-email">E-mail <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="email" id="ev-email" name="email" required maxlength="180"
                   autocomplete="email" inputmode="email" value="<?= $ev('email') ?>"<?= field_aria($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="ev-phone">Telefon <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="tel" id="ev-phone" name="phone" required maxlength="50"
                   autocomplete="tel" inputmode="tel" value="<?= $ev('phone') ?>"<?= field_aria($errors, 'phone') ?>>
            <?= field_error($errors, 'phone') ?>
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="ev-type">Typ akce <span class="req" aria-hidden="true">*</span></label>
            <select class="form__input form__select" id="ev-type" name="event_type" required<?= field_aria($errors, 'event_type') ?>>
                <option value="">— vyberte —</option>
                <?php foreach ($EVENT_TYPES as $t): ?>
                    <option value="<?= e($t) ?>" <?= (($old['event_type'] ?? '') === $t) ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'event_type') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="ev-term">Předpokládaný termín</label>
            <input class="form__input" type="text" id="ev-term" name="term" maxlength="120"
                   placeholder="např. duben 2026 nebo víkend" value="<?= $ev('term') ?>">
        </div>
    </div>

    <div class="form__row form__row--2">
        <div class="form__group">
            <label class="form__label" for="ev-guests">Počet osob <span class="req" aria-hidden="true">*</span></label>
            <input class="form__input" type="number" id="ev-guests" name="guests" required min="1" max="500" step="1"
                   inputmode="numeric" value="<?= ($old['guests'] ?? '') !== '' ? $ev('guests') : '' ?>"<?= field_aria($errors, 'guests') ?>>
            <?= field_error($errors, 'guests') ?>
        </div>
        <div class="form__group">
            <label class="form__label" for="ev-acc">Potřebujete ubytování? <span class="req" aria-hidden="true">*</span></label>
            <select class="form__input form__select" id="ev-acc" name="needs_accommodation" required<?= field_aria($errors, 'needs_accommodation') ?>>
                <option value="">— vyberte —</option>
                <?php foreach ($EVENT_NEEDACC as $t): ?>
                    <option value="<?= e($t) ?>" <?= (($old['needs_accommodation'] ?? '') === $t) ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'needs_accommodation') ?>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group">
            <label class="form__label" for="ev-catering">Stravování <span class="req" aria-hidden="true">*</span></label>
            <select class="form__input form__select" id="ev-catering" name="catering" required<?= field_aria($errors, 'catering') ?>>
                <option value="">— vyberte —</option>
                <?php foreach ($EVENT_CATERING as $t): ?>
                    <option value="<?= e($t) ?>" <?= (($old['catering'] ?? '') === $t) ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'catering') ?>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group">
            <label class="form__label" for="ev-program">Technické požadavky / program</label>
            <textarea class="form__input form__textarea" id="ev-program" name="program" rows="3" maxlength="2000"
                      placeholder="Projektor, uspořádání salónku, časový plán…"><?= $ev('program') ?></textarea>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group">
            <label class="form__label" for="ev-message">Zpráva</label>
            <textarea class="form__input form__textarea" id="ev-message" name="message" rows="3" maxlength="2000"
                      placeholder="Cokoli dalšího, co bychom měli vědět."><?= $ev('message') ?></textarea>
        </div>
    </div>

    <div class="form__row">
        <div class="form__group form__group--check">
            <label class="form__check">
                <input type="checkbox" id="ev-consent" name="consent" value="1" required<?= field_aria($errors, 'consent') ?>>
                <span>Souhlasím se zpracováním osobních údajů za účelem vyřízení poptávky.
                    <span class="req" aria-hidden="true">*</span></span>
            </label>
            <?= field_error($errors, 'consent') ?>
        </div>
    </div>

    <button class="btn btn--primary form__submit" type="submit">
        <?= icon('send', 'icon') ?>
        <span>Odeslat poptávku akce</span>
    </button>
    <p class="form__note">Pole označená <span class="req" aria-hidden="true">*</span> jsou povinná.
        Kapacitu a uspořádání potvrdíme podle typu akce.</p>
</form>
