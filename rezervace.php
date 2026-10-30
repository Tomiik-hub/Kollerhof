<?php
declare(strict_types=1);

// Keep processing before all output; both forms retain their original security layer.
require_once __DIR__ . '/includes/booking-process.php';

$pageTitle = 'Rezervace a poptávka – Hotel Kollerhof';
$pageDescription = 'Nezávazná poptávka ubytování nebo akce v Hotelu Kollerhof na Šumavě. Pošlete nám termín a základní informace a my se vám ozveme s nabídkou.';
$currentPage = 'rezervace';
$pageStyles = ['booking'];
$accActive = (($submittedForm ?? '') !== 'event');

require_once __DIR__ . '/includes/header.php';
?>

<section class="booking-intro kh-shell kh-reveal" aria-labelledby="booking-title">
    <div><h1 id="booking-title">Váš pobyt<br><em>začíná tady.</em></h1></div>
    <p>Pošlete nám termín a základní informace. Ozveme se vám s dostupností a konkrétní nabídkou.</p>
</section>

<section class="booking-workspace kh-shell" data-booking-workspace data-booking-active="<?= $accActive ? 'accommodation' : 'event' ?>" aria-label="Rezervace a poptávka">
    <aside class="booking-host kh-reveal" aria-labelledby="booking-help-title">
        <div class="booking-host__photo"><img src="img/highres/balcony-view.jpg" alt="Výhled z balkonu do šumavského údolí" width="1000" height="750" fetchpriority="high"></div>
        <div class="booking-host__body">
            <h2 id="booking-help-title">Potřebujete poradit?</h2>
            <p>Rádi vám pomůžeme vybrat ten správný pokoj podle počtu hostů a termínu. Ozvěte se nám telefonicky nebo e-mailem.</p>
            <div class="booking-host__phones">
                <a href="tel:+420376390113">+420 376 390 113</a>
                <a href="tel:+420602257482">+420 602 257 482</a>
                <a href="tel:+420724555108">+420 724 555 108 <span translate="no">Deutsch</span></a>
            </div>
            <a class="booking-host__email" href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a>
            <p class="booking-host__address">Hotel Kollerhof<br><span translate="no">Hamry na Šumavě 29 · 340 22 Nýrsko</span></p>
        </div>
    </aside>

    <div class="booking-main kh-reveal">
        <nav class="booking-switch" aria-label="Typ poptávky" data-booking-tabs>
            <a class="booking-switch__item<?= $accActive ? ' is-active' : '' ?>" id="booking-tab-accommodation" href="#formular" data-booking-tab="accommodation"<?= $accActive ? ' aria-current="true"' : '' ?>>Poptat ubytování</a>
            <a class="booking-switch__item<?= $accActive ? '' : ' is-active' ?>" id="booking-tab-event" href="#formular-akce" data-booking-tab="event"<?= $accActive ? '' : ' aria-current="true"' ?>>Poptat akci</a>
        </nav>

        <section class="booking-panel" id="formular" data-booking-panel="accommodation" aria-labelledby="booking-accommodation-title">
            <header class="booking-panel__intro">
                <h2 id="booking-accommodation-title">Poptávka ubytování</h2>
                <p>Pošlete termín a počet hostů. Doporučíme vhodný pokoj a potvrdíme cenu i dostupnost.</p>
            </header>
            <?php
            $errors = $errorsAcc; $old = $oldAcc; $formStatus = $statusAcc; $formMessage = $msgAcc;
            require __DIR__ . '/includes/booking-form.php';
            ?>
        </section>

        <section class="booking-panel booking-panel--event" id="formular-akce" data-booking-panel="event" aria-labelledby="booking-event-title">
            <header class="booking-panel__intro">
                <h2 id="booking-event-title">Poptávka akce</h2>
                <p>Napište nám příležitost, předběžný termín a počet hostů. Ozveme se s konkrétní nabídkou a potvrdíme vhodné uspořádání i kapacitu.</p>
            </header>
            <?php
            $errors = $errorsEvent; $old = $oldEvent; $formStatus = $statusEvent; $formMessage = $msgEvent;
            require __DIR__ . '/includes/event-form.php';
            ?>
        </section>

        <p class="booking-privacy"><?= icon('shield-check', 'icon') ?><span>Vaše údaje zpracováváme pouze pro vyřízení poptávky.</span></p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
