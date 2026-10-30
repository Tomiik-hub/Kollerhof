<?php
declare(strict_types=1);

/**
 * kontakt.php – samostatná kontaktní stránka s poptávkovým formulářem.
 * Formulář (booking-form.php) vždy odesílá na rezervace.php – jediné místo
 * zpracování POST. Sem se proto jen vykresluje.
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Kontakt – Hotel Kollerhof, Šumava';
$pageDescription = 'Kontaktujte Hotel Kollerhof v Hamrech na Šumavě. Telefon, e-mail, adresa a nezávazný poptávkový formulář.';
$currentPage     = 'kontakt';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="page-hero__eyebrow">Kontakt</p>
        <h1 class="page-hero__title">Ozvěte se nám</h1>
        <p class="page-hero__lead">
            Napište nám nezávaznou poptávku nebo zavolejte — rádi poradíme s výběrem
            pokoje, termínu i programu a ozveme se s potvrzením dostupnosti.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact" id="formular">
            <div class="contact__info reveal">
                <h2 class="contact__subtitle">Hotel Kollerhof</h2>
                <ul class="contact__list">
                    <li><?= icon('map-pin', 'icon') ?>
                        <span>Hamry na Šumavě 29<br>340 22 Nýrsko</span></li>
                    <li><?= icon('phone', 'icon') ?>
                        <span><a href="tel:+420376390113">+420 376 390 113</a><br>
                        <a href="tel:+420602257482">+420 602 257 482</a><br>
                        <a href="tel:+420724555108">+420 724 555 108</a> (Deutsch)</span></li>
                    <li><?= icon('mail', 'icon') ?>
                        <span><a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a></span></li>
                    <li><?= icon('clock', 'icon') ?>
                        <span>Recepce a příjezdy hostů po předchozí domluvě.</span></li>
                    <li><?= icon('shield-check', 'icon') ?>
                        <span>Vaše údaje zpracováváme pouze pro vyřízení poptávky.</span></li>
                </ul>

                <div class="contact__map">
                    <!-- MÍSTO PRO MAPU (volitelně). Pro přísné CSP doporučujeme statický
                         obrázek mapy nebo odkaz, ne vložený iframe třetí strany. -->
                    <a class="btn btn--ghost" href="https://mapy.cz/?q=Hamry+na+%C5%A0umav%C4%9B+29" target="_blank" rel="noopener">
                        <?= icon('map-pin', 'icon') ?>
                        <span>Zobrazit na mapě</span>
                    </a>
                </div>
            </div>

            <div class="contact__form reveal">
                <?php require __DIR__ . '/includes/booking-form.php'; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
