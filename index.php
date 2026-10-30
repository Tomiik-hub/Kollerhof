<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Hotel Kollerhof – Vítejte na Šumavě';
$pageDescription = 'Hotel Kollerhof v Hamrech na Šumavě. Pokoje s balkonem, domácí kuchyně, zvěřinové speciality a les hned za dveřmi.';
$currentPage = 'index';
$pageStyles = ['home'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="home-welcome" data-welcome aria-label="Vítejte v hotelu Kollerhof" hidden>
    <video data-src="assets/video/forest-loop.mp4" muted playsinline preload="none" poster="assets/video/forest-poster.jpg" aria-hidden="true"></video>
    <div class="home-welcome__copy"><p>Hotel Kollerhof</p><strong>Vítejte na Šumavě.</strong><span>Jsme rádi, že jste tady.</span></div>
    <button type="button" class="home-welcome__skip" data-welcome-skip>Přejít na web</button>
</div>
<section class="home-hero" aria-labelledby="hero-title">
    <div class="home-hero__photo" data-image-deck data-deck-interval="6200">
        <img class="is-active" src="img/highres/hotel-exterior-garden.jpg" alt="Letní zahrada u hotelu Kollerhof" width="1280" height="924" fetchpriority="high">
        <img src="img/highres/hotel-front-day.jpg" alt="Dřevěné balkony Hotelu Kollerhof nad zelenou loukou" width="1280" height="854" aria-hidden="true">
        <img src="img/highres/hotel-night.jpg" alt="Večerní světla hotelu Kollerhof" width="1280" height="925" aria-hidden="true">
    </div>
    <div class="home-hero__shade"></div>
    <div class="home-hero__content kh-shell">
        <h1 id="hero-title"><small>Horský hotel & restaurace</small>Kollerhof.</h1>
        <p class="home-hero__slogan">Blízko lesům. Blízko sobě.</p>
        <a class="kh-button kh-button--light" href="ubytovani.php">Objevte naše pokoje</a>
    </div>
</section>
<section class="home-intro" aria-labelledby="intro-title">
    <div class="kh-shell home-intro__grid">
        <div class="home-intro__copy kh-reveal"><h2 class="kh-title" id="intro-title">Dovolená<br>mezi lesy.<br><em>U nás v Hamrech.</em></h2><p class="kh-lead">Z balkonu se díváte do údolí, od hotelu vyrazíte rovnou do přírody. Na Kollerhofu na vás čeká pohodlný pokoj, domácí kuchyně a Šumava v každém ročním období.</p><a class="kh-button" href="ubytovani.php">Vybrat si ubytování</a></div>
        <div class="home-intro__photos kh-reveal">
            <figure class="home-intro__view" data-image-deck data-deck-interval="5600"><img class="is-active" src="img/highres/balcony-view.jpg" alt="Výhled z balkonu do šumavského údolí" width="1000" height="750" loading="lazy"><img src="img/highres/hotel-lawn.jpg" alt="Podzimní krajina kolem Kollerhofu" width="1000" height="750" loading="lazy" aria-hidden="true"><img src="img/fotky/zimapredek.jpg" alt="Zimní Kollerhof pod sněhem" width="1000" height="750" loading="lazy" aria-hidden="true"></figure>
            <figure class="home-intro__detail" data-image-deck data-deck-interval="6600"><img class="is-active" src="img/highres/restaurant-tiled-stove.jpg" alt="Kachlová kamna v restauraci" width="750" height="1000" loading="lazy"><img src="img/fotky/j%C3%ADdlo/kafesnidane.jpg" alt="Káva při snídani" width="750" height="1000" loading="lazy" aria-hidden="true"></figure>
        </div>
    </div>
</section>
<section class="forest-journey" data-scroll-story aria-label="Od rána do večera na Šumavě">
    <div class="forest-journey__stage">
        <?php $scenes = [
            ['S výhledem<br>do nového dne.','Otevřete balkon a pusťte dovnitř horský vzduch. Snídaně už na vás čeká.','img/highres/hotel-terrace-valley.jpg','Výhled z hotelové terasy na šumavské kopce','ubytovani.php','Prohlédnout pokoje'],
            ['Dál od shonu.<br>Hlouběji do lesů.','Po svých, na kole nebo v zimě na běžkách. Lesní cesty začínají kousek od hotelu.','img/okoli/cerne-jezero.webp','Černé jezero obklopené šumavským lesem','okoli.php','Vyrazit do okolí'],
            ['Venku se stmívá.<br>Uvnitř je dobře.','Po dni venku voní večeře ještě lépe. Dejte si něco dobrého a zůstaňte klidně o chvíli déle.','img/highres/hotel-night.jpg','Rozsvícený Kollerhof za soumraku','restaurace.php','Nahlédnout do restaurace'],
        ]; foreach($scenes as $i=>[$heading,$copy,$photo,$alt,$href,$label]): ?>
        <article class="forest-journey__chapter" data-journey-chapter>
            <div class="forest-journey__image"><img src="<?= e($photo) ?>" alt="<?= e($alt) ?>" width="1280" height="925" loading="lazy" data-journey-image></div>
            <div class="forest-journey__content kh-shell" data-journey-copy><h2><?= $heading ?></h2><p><?= e($copy) ?></p><a class="kh-button kh-button--glass" href="<?= e($href) ?>"><?= e($label) ?></a></div>
            <?php if ($i === 1): ?><small class="forest-journey__credit" translate="no"><a href="https://commons.wikimedia.org/wiki/File:%C5%A0umava_-_%C4%8Cern%C3%A9_jezero_(2).jpg" target="_blank" rel="noopener">Lubor Ferenc</a> · <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a></small><?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="home-dining" aria-labelledby="dining-title">
    <div class="home-dining__main" data-image-deck data-deck-interval="6000"><img class="is-active" src="img/highres/restaurant-table.jpg" alt="Společný stůl s domácími jídly" width="1000" height="750" loading="lazy"><img src="img/highres/restaurant-terrace-meal.jpg" alt="Oběd na hotelové terase" width="1000" height="750" loading="lazy" aria-hidden="true"><img src="img/highres/restaurant-interior.jpg" alt="Připravené stoly v restauraci Kollerhof" width="1000" height="750" loading="lazy" aria-hidden="true"></div>
    <div class="home-dining__copy kh-reveal"><span class="kh-label">Restaurace Kollerhof</span><h2 id="dining-title">Šumava<br><em>na talíři.</em></h2><p>Poctivá česká kuchyně a zvěřina z revíru, který sami obhospodařujeme. Na oběd po výletě i na večeři s přáteli.</p><a class="kh-button" href="restaurace.php">Ke stolu</a><span class="home-dining__signature" aria-hidden="true"></span></div>
</section>
<section class="home-moments kh-section" aria-labelledby="moments-title"><div class="kh-shell">
    <div class="home-section-heading kh-reveal"><h2 class="kh-title" id="moments-title">Místo, které<br>má své kouzlo.</h2><a class="kh-link" href="galerie.php">Celá fotogalerie</a></div>
    <div class="home-moments__grid">
    <?php foreach ([['img/highres/hotel-balconies-detail.jpg','Dřevěné balkony s muškáty'],['img/highres/restaurant-interior.jpg','Světlo v hotelové restauraci'],['img/fotky/zimapredek.jpg','Kollerhof pod sněhem']] as [$photo,$caption]): ?>
        <button type="button" class="gallery__item home-moments__photo kh-reveal" data-caption="<?= e($caption) ?>" aria-label="Otevřít náhled: <?= e($caption) ?>"><img src="<?= e($photo) ?>" alt="<?= e($caption) ?>" width="1000" height="750" loading="lazy"></button>
    <?php endforeach; ?>
    </div>
</div></section>
<section class="showcase" aria-label="Atmosféra Kollerhofu"><div class="showcase__img" data-scroll-drift aria-hidden="true"></div><div class="showcase__inner kh-reveal"><p class="showcase__label">Od lesa až na talíř</p><p class="showcase__quote">„Klid u lesa, teplá večeře a ticho, ve kterém je slyšet jen <em>Šumava</em>.“</p><a class="kh-button kh-button--light" href="rezervace.php">Rezervovat pobyt</a></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
