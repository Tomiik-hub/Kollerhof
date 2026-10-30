<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Restaurace – Hotel Kollerhof, Šumava';
$pageDescription = 'Domácí česká kuchyně, sezónní zvěřina z vlastního revíru a posezení na terase. Poznejte restauraci hotelu Kollerhof v Hamrech na Šumavě.';
$currentPage     = 'restaurace';
$pageStyles      = ['hospitality'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="dining-cinema" aria-labelledby="dining-title">
    <div class="dining-cinema__photos" data-image-deck>
        <img class="is-active" src="img/highres/restaurant-kitchen-plates.jpg" alt="Čerstvě připravená jídla z kuchyně hotelu Kollerhof" width="1024" height="768" fetchpriority="high">
        <img src="img/highres/restaurant-table.jpg" alt="Společný oběd v restauraci Kollerhof" width="1024" height="768" aria-hidden="true" loading="lazy">
        <img src="img/highres/restaurant-terrace-meal.jpg" alt="Oběd na slunné terase hotelu Kollerhof" width="1024" height="768" aria-hidden="true" loading="lazy">
    </div>
    <div class="dining-cinema__content kh-shell">
        <p class="hospitality-label">Restaurace Kollerhof · Hamry na Šumavě</p>
        <div class="dining-cinema__copy">
            <h1 id="dining-title">Dobře jíst.<br><em>Dlouho posedět.</em></h1>
            <p>Domácí česká kuchyně, sezónní zvěřina a stůl, od kterého se nespěchá.</p>
            <a class="kh-button kh-button--light" href="tel:+420376390113"><?= icon('phone', 'icon') ?><span>Domluvit si stůl</span></a>
        </div>
    </div>
</section>

<div class="dining-service">
    <div class="kh-shell dining-service__inner">
        <p><?= icon('coffee', 'icon') ?><span>Snídaně formou bufetu</span></p>
        <p><?= icon('leaf', 'icon') ?><span>Zvěřina z vlastního revíru</span></p>
        <p><?= icon('utensils', 'icon') ?><span>Letní terasa</span></p>
        <a href="tel:+420376390113"><?= icon('phone', 'icon') ?><span>+420 376 390 113</span></a>
    </div>
</div>

<section class="dining-craft kh-section" id="nase-kuchyne" aria-labelledby="kitchen-title">
    <div class="kh-shell">
        <header class="dining-craft__heading kh-reveal">
            <p class="hospitality-label">Z naší kuchyně</p>
            <h2 id="kitchen-title">Poctivý základ. <em>Vlastní rukopis.</em></h2>
            <p>Vaříme tradiční česká jídla a sezónní speciality. Ráno začínáme snídaní, po výletě vás usadíme k obědu a večer si u nás můžete prostě jen dobře posedět.</p>
        </header>
        <div class="dining-craft__composition">
            <button class="gallery__item dining-craft__chef kh-reveal" type="button" data-caption="Domácí kuchyně hotelu Kollerhof" aria-label="Zvětšit fotografii z naší kuchyně">
                <img src="img/highres/restaurant-dumpling.jpg" alt="Domácí kuchyně v hotelové restauraci" width="1024" height="768" loading="lazy">
                <span>U nás v kuchyni</span>
            </button>
            <div class="dining-craft__tastes kh-reveal">
                <button class="gallery__item" type="button" data-caption="Specialita z kuchyně Kollerhofu" aria-label="Zvětšit fotografii jídla">
                    <img src="img/highres/restaurant-speciality.jpg" alt="Masová specialita s bramborovými kroketami a zeleninou" width="1024" height="768" loading="lazy">
                </button>
                <button class="gallery__item" type="button" data-caption="Společný oběd v restauraci Kollerhof" aria-label="Zvětšit fotografii společného oběda">
                    <img src="img/highres/restaurant-lunch.jpg" alt="Oběd u prostřeného stolu v Kollerhofu" width="1024" height="768" loading="lazy">
                </button>
            </div>
            <article class="dining-craft__origin kh-reveal">
                <p class="hospitality-label">Známe její původ</p>
                <h3>Zvěřina z&nbsp;vlastního revíru.</h3>
                <p>Zvěřinu z okolního revíru sami zpracováváme. Známe její původ a v kuchyni jí věnujeme péči, kterou si zaslouží.</p>
                <a class="kh-link" href="revir.php">Náš lovecký revír</a>
            </article>
        </div>
    </div>
</section>

<section class="dining-places kh-shell" id="akce" aria-labelledby="dining-room-title">
    <h2 class="dining-places__title kh-reveal" id="dining-room-title">Kde budete dnes sedět?</h2>
    <div class="dining-places__grid">
        <article class="dining-place dining-place--inside kh-reveal">
            <img src="img/highres/restaurant-interior.jpg" alt="Prosvětlená restaurace s dřevěným nábytkem a prostřenými stoly" width="1024" height="768" loading="lazy">
            <div class="dining-place__capacity"><?= icon('users', 'icon') ?><span>60–70 míst v restauraci</span></div>
            <div class="dining-place__body">
                <p class="hospitality-label">Uvnitř</p>
                <h3>U stolu. U krbu. Spolu.</h3>
                <p>Restaurace a rustikální salónek pro oběd ve dvou, rodinnou oslavu i firemní setkání.</p>
                <a class="kh-button kh-button--light" href="akce.php">Oslavy a setkání</a>
            </div>
        </article>
        <article class="dining-place dining-place--outside kh-reveal" id="terasa">
            <img src="img/highres/restaurant-terrace-meal.jpg" alt="Letní posezení na terase hotelu Kollerhof" width="1024" height="768" loading="lazy">
            <div class="dining-place__body">
                <p class="hospitality-label">Venku</p>
                <h3>Ještě kávu na terase.</h3>
                <p>Za teplého počasí prostíráme i venku. Na oběd, kávu nebo večeři po dni v horách.</p>
                <a class="kh-link" href="tel:+420376390113">Domluvit návštěvu</a>
            </div>
        </article>
    </div>
</section>

<section class="dining-reservation kh-shell kh-reveal" aria-labelledby="dining-invitation-title">
    <div class="dining-reservation__mark"><?= icon('utensils', 'icon') ?></div>
    <p class="hospitality-label">Těšíme se na vás</p>
    <h2 id="dining-invitation-title">Přijeďte s chutí.</h2>
    <p>Stůl i návštěvu větší společnosti si s námi domluvte předem.</p>
    <div class="dining-reservation__actions">
        <a class="kh-button" href="tel:+420376390113"><?= icon('phone', 'icon') ?><span>Zavolat do restaurace</span></a>
        <a class="kh-link" href="rezervace.php">Zůstat i přes noc</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
