<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Fotogalerie – Hotel Kollerhof, Šumava';
$pageDescription = 'Prohlédněte si skutečné fotografie hotelu Kollerhof, pokojů, restaurace a okolní Šumavy.';
$currentPage = 'galerie';
$pageStyles = ['gallery'];
require_once __DIR__ . '/includes/header.php';
$photos = [
 ['hotel','img/highres/hotel-front-day.jpg','Kollerhof nad šumavskou loukou'],
 ['okoli','img/highres/balcony-view.jpg','Výhled z balkonu do šumavského údolí'],
 ['pokoje','img/highres/hotel-room-wide.jpg','Hotelový pokoj s balkonem'],
 ['restaurace','img/highres/restaurant-interior.jpg','Světlo v hotelové restauraci'],
 ['restaurace','img/highres/restaurant-table.jpg','Společně u stolu'],
 ['hotel','img/highres/hotel-night.jpg','Hotel za soumraku'],
 ['pokoje','img/highres/guesthouse-room-portrait.jpg','Podkrovní pokoj v penzionu'],
 ['hotel','img/highres/hotel-balconies-detail.jpg','Dřevěné balkony s muškáty'],
 ['restaurace','img/highres/restaurant-terrace-meal.jpg','Oběd na letní terase'],
 ['okoli','img/highres/hotel-lawn.jpg','Podzim v Hamrech'],
 ['pokoje','img/highres/hotel-double-bed.jpg','Dvoulůžkový hotelový pokoj'],
 ['okoli','img/fotky/prehrada.jpg','Údolí v okolí Hamrů'],
 ['pokoje','img/highres/hotel-room-seating.jpg','Posezení u balkonových dveří'],
 ['hotel','img/fotky/zimapredek.jpg','Kollerhof pod sněhem'],
 ['restaurace','img/highres/restaurant-tiled-stove.jpg','Kachlová kamna v restauraci'],
 ['okoli','img/fotky/prehrada2.jpg','Vodní hladina uprostřed lesů'],
 ['restaurace','img/highres/restaurant-dumpling.jpg','Z naší kuchyně'],
 ['pokoje','img/highres/hotel-bedroom-warm.jpg','Odpočinek v hotelovém pokoji'],
 ['restaurace','img/highres/restaurant-room.jpg','Světlo v hotelové restauraci'],
 ['hotel','img/fotky/hotelkamen.jpg','Příchod k hotelu'],
 ['pokoje','img/highres/hotel-bathroom.jpg','Koupelna hotelového pokoje'],
 ['hotel','img/fotky/zima_zadni.jpg','Zimní krajina za hotelem'],
 ['restaurace','img/fotky/j%C3%ADdlo/kafesnidane.jpg','První ranní káva'],
 ['okoli','img/fotky/kostel.jpg','Kostel v Hamrech'],
];
$album = [
    [$photos[0], 'Kollerhof'],
    [$photos[2], 'Pokoje'],
    [$photos[3], 'U stolu'],
    [$photos[8], 'Na terase'],
    [$photos[1], 'Výhledy'],
    [$photos[5], 'Za soumraku'],
];
?>
<section class="gallery-tour" data-gallery-tour data-mode="manual" aria-label="Fotografické album hotelu">
    <div class="gallery-tour__stage" data-tour-stage>
            <div class="gallery-tour__frame" id="gallery-album">
                <?php foreach ($album as $i => [$frame, $label]): [$category, $photo, $caption] = $frame; ?>
                <figure class="gallery-tour__slide<?= $i === 0 ? ' is-active' : '' ?>" data-tour-slide aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
                    <img src="<?= e($photo) ?>" alt="<?= e($caption) ?>" width="1280" height="915" loading="eager" <?= $i === 0 ? 'fetchpriority="high"' : 'fetchpriority="low"' ?> decoding="async">
                    <figcaption class="gallery-tour__source"><span data-tour-title><?= e($label) ?></span><span data-tour-caption><?= e($caption) ?></span></figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
            <div class="gallery-tour__shade" aria-hidden="true"></div>
            <div class="gallery-tour__top">
                <h1 id="gallery-title">Kollerhof <em>v obrazech.</em></h1>
                <a class="gallery-tour__overview" href="#fotografie">Přehled fotografií</a>
            </div>
            <div class="gallery-tour__bottom">
                <div class="gallery-tour__caption">
                    <h2 data-tour-current-title><?= e($album[0][1]) ?></h2>
                    <p data-tour-current-caption><?= e($album[0][0][2]) ?></p>
                </div>
                <div class="gallery-tour__controls" data-tour-controls hidden>
                    <div class="gallery-tour__mode" role="group" aria-label="Způsob prohlížení">
                        <button type="button" data-tour-mode="scroll" aria-pressed="false">Posouváním</button>
                        <button type="button" data-tour-mode="manual" aria-pressed="true">Tlačítky</button>
                    </div>
                    <div class="gallery-tour__navigation">
                        <button type="button" data-tour-prev aria-controls="gallery-album" aria-label="Předchozí fotografie" disabled><?= icon('chevron-left', 'icon') ?></button>
                        <span class="gallery-tour__number" data-tour-count>01 / <?= str_pad((string) count($album), 2, '0', STR_PAD_LEFT) ?></span>
                        <button type="button" data-tour-next aria-controls="gallery-album" aria-label="Další fotografie"><?= icon('chevron-right', 'icon') ?></button>
                    </div>
                    <div class="gallery-tour__pagination" role="group" aria-label="Vybrat fotografii">
                        <?php foreach ($album as $i => [$frame, $label]): ?>
                        <button type="button" data-tour-goto="<?= $i ?>" aria-controls="gallery-album" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="Otevřít náhled: <?= e($frame[2]) ?>"><span aria-hidden="true"></span></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <span class="gallery-tour__announcement" data-tour-announcement aria-live="polite" aria-atomic="true"></span>
    </div>
</section>
<section class="gallery-collection kh-shell" id="fotografie" aria-label="Fotogalerie hotelu">
    <div class="gallery-toolbar"><div class="gallery-filters" role="group" aria-label="Filtrovat fotografie">
    <?php foreach(['all'=>'Vše','hotel'=>'Hotel','pokoje'=>'Pokoje','restaurace'=>'U stolu','okoli'=>'Šumava'] as $key=>$label): ?>
    <button type="button" data-gallery-filter="<?= e($key) ?>" aria-controls="gallery-photographs" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= e($label) ?></button>
    <?php endforeach; ?>
    </div><span class="gallery-total" aria-live="polite"><span data-gallery-count><?= count($photos) ?></span> <span>fotografií</span></span></div>
    <div class="gallery-photographs" id="gallery-photographs" data-gallery-grid>
    <?php foreach($photos as $i=>[$category,$photo,$caption]): ?>
    <button class="gallery__item gallery-print" type="button" data-category="<?= e($category) ?>" data-caption="<?= e($caption) ?>" aria-label="Otevřít náhled: <?= e($caption) ?>">
            <img src="<?= e($photo) ?>" alt="<?= e($caption) ?>" width="1000" height="750" loading="lazy" decoding="async">
        <span class="gallery-print__overlay" aria-hidden="true"><span class="gallery-print__caption"><?= e($caption) ?></span><span class="gallery-print__zoom"><?= icon('plus','icon') ?></span></span>
    </button>
    <?php endforeach; ?>
    </div>
</section>
<section class="gallery-invitation kh-shell kh-reveal"><h2>Naživo je to ještě lepší.</h2><a class="kh-button" href="rezervace.php">Naplánovat pobyt</a></section>
<script src="assets/js/gallery-tour.js?v=<?= filemtime(__DIR__ . '/assets/js/gallery-tour.js') ?>" defer></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
