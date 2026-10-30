<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Hotelové pokoje – Hotel Kollerhof, Šumava';
$pageDescription = 'Jednolůžkové, dvoulůžkové a rodinné pokoje v Hotelu Kollerhof v Hamrech. Vlastní koupelna, snídaně formou bufetu a parkování v ceně pobytu.';
$currentPage = 'ubytovani';
$pageStyles = ['stay'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="rooms-intro stay-shell" aria-labelledby="rooms-title">
    <header class="stay-page-heading">
        <a class="stay-backlink" href="ubytovani.php">Všechno ubytování</a>
        <h1 id="rooms-title">Hotelové <em>pokoje.</em></h1>
        <p>V hlavní budově Kollerhofu. Snídaně, vlastní koupelna a Šumava za okny.</p>
    </header>
    <div class="rooms-mosaic" id="fotografie" aria-label="Fotografie hotelových pokojů">
        <div class="rooms-mosaic__main stay-image-deck" data-image-deck>
            <img class="is-active" src="img/highres/hotel-room-wide.jpg" alt="Hotelový pokoj s balkonem a dřevěnou podlahou" width="1280" height="915" fetchpriority="high">
            <img src="img/highres/hotel-double-bed.jpg" alt="Interiér pokoje v hotelu Kollerhof" width="1280" height="913" loading="lazy">
            <img src="img/highres/hotel-bedroom-warm.jpg" alt="Další z hotelových pokojů Kollerhofu" width="1280" height="915" loading="lazy">
            <div class="stay-deck-tools"><button type="button" data-deck-prev aria-label="Předchozí fotografie"><?= icon('chevron-left') ?></button><span data-deck-count aria-live="off">1 / 3</span><button type="button" data-deck-next aria-label="Další fotografie"><?= icon('chevron-right') ?></button></div>
        </div>
        <button class="gallery__item stay-gallery-photo rooms-mosaic__detail" type="button" data-caption="Posezení v hotelovém pokoji" aria-label="Zvětšit fotografii: Posezení v hotelovém pokoji"><img src="img/highres/hotel-room-seating.jpg" alt="Posezení u balkonu v hotelovém pokoji" width="1280" height="929"><span>Prostor pro odpočinek</span></button>
        <button class="gallery__item stay-gallery-photo rooms-mosaic__bath" type="button" data-caption="Koupelna hotelového pokoje" aria-label="Zvětšit fotografii: Koupelna hotelového pokoje"><img src="img/highres/hotel-bathroom.jpg" alt="Koupelna hotelového pokoje" width="1280" height="917"><span>Vlastní koupelna</span></button>
    </div>
    <div class="rooms-photo-caption"><span>Nahlédnutí do hotelových pokojů</span><a class="kh-link" href="galerie.php">Další fotografie</a></div>
</section>

<section class="room-catalogue" id="pokoje" aria-labelledby="catalogue-title">
    <div class="stay-shell">
        <header class="stay-section-heading"><h2 id="catalogue-title">Vyberte svůj pokoj.</h2><p>Pro jednu noc i delší pobyt. Snídaně a parkování jsou v ceně.</p></header>
        <div class="room-catalogue__list">
            <?php
            $roomTypes = [
                ['jednoluzkovy-pokoj', 'Jednolůžkový pokoj', '1 host', 'Pro samostatné cesty i pracovní pobyt.', [['Lůžka', '1 lůžko'], ['Koupelna', 'Vlastní sprcha a WC'], ['V pokoji', 'Balkon, předsíňka, LED TV/SAT']], 'Jednolůžkový pokoj'],
                ['dvouluzkove', 'Dvoulůžkový pokoj', '2 hosté', 'Pro společný víkend i delší dovolenou.', [['Lůžka', '2 lůžka, možnost přistýlky'], ['Koupelna', 'Vlastní sprcha a WC'], ['V pokoji', 'Balkon, předsíňka, LED TV/SAT']], 'Dvoulůžkový pokoj'],
                ['rodinny-pokoj', 'Rodinný pokoj / apartmán', 'Až 4 hosté', 'Dvě oddělené ložnice pro rodinnou dovolenou.', [['Dispozice', 'Dvě oddělené ložnice'], ['Koupelna', 'Společná sprcha a WC'], ['V pokoji', 'TV/SAT']], 'Rodinný pokoj / apartmán'],
            ];
            foreach ($roomTypes as [$id, $title, $capacity, $description, $specs, $value]): ?>
            <article class="room-record" id="<?= e($id) ?>">
                <div class="room-record__name"><span class="room-record__capacity"><?= e($capacity) ?></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div>
                <dl class="room-record__specs"><?php foreach ($specs as [$label, $spec]): ?><div><dt><?= e($label) ?></dt><dd><?= e($spec) ?></dd></div><?php endforeach; ?></dl>
                <div class="room-record__action"><a class="kh-button" href="rezervace.php?room=<?= e(rawurlencode($value)) ?>#formular" aria-label="<?= e('Poptat: ' . $title) ?>">Poptat pokoj</a></div>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="room-catalogue__note">Cenu a dostupnost potvrdíme podle termínu a délky pobytu.</p>
    </div>
</section>

<section class="stay-facilities stay-shell" id="vybaveni" aria-labelledby="facilities-title">
    <div class="stay-facilities__photo"><img src="img/highres/restaurant-window.jpg" alt="Restaurace v hlavní budově Kollerhofu" width="1536" height="2048" loading="lazy"></div>
    <div class="stay-facilities__body">
        <h2 id="facilities-title">Všechno po ruce.</h2>
        <dl class="stay-facilities__list">
            <div><dt>Snídaně</dt><dd>Formou bufetu, každé ráno v ceně vašeho pobytu.</dd></div>
            <div><dt>Parkování</dt><dd>Parkovací místo u hotelu je pro ubytované hosty zdarma.</dd></div>
            <div><dt>Kola a lyže</dt><dd>Úschovna kol a prostor pro lyže v hotelu a areálu.</dd></div>
            <div><dt>Restaurace a sauna</dt><dd>Obojí přímo v hotelu. Návštěvu sauny si domluvte předem.</dd></div>
        </dl>
        <p class="stay-facilities__note">Dostupnost dobíjení elektrokol a koloběžek vám potvrdíme při rezervaci.</p>
        <div class="stay-text-links"><a class="kh-link" href="restaurace.php">Restaurace</a><a class="kh-link" href="sauna.php">Více o sauně</a></div>
    </div>
</section>

<section class="stay-endnote" id="poptavka"><h2>Pár dní na Šumavě?</h2><p>Napište nám termín. Najdeme pro vás místo.</p><div><a class="kh-button" href="rezervace.php">Nezávazně poptat pobyt</a><a class="kh-link" href="penzion.php">Prohlédnout také penzion</a></div></section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
