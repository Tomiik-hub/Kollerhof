<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Ubytování – Hotel Kollerhof, Šumava';
$pageDescription = 'Hotelové pokoje i samostatný penzion v areálu Kollerhofu. Vyberte si ubytování pro jednoho, dva nebo celou rodinu. Snídaně a parkování v ceně.';
$currentPage = 'ubytovani';
$pageStyles = ['stay'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="stay-index stay-shell" aria-labelledby="stay-title">
    <header class="stay-page-heading">
        <h1 id="stay-title">Váš pokoj <em>na Šumavě.</em></h1>
        <p>V hlavní budově hotelu, nebo v samostatném penzionu. Na víkend i na celou dovolenou.</p>
    </header>
    <div class="stay-properties">
        <article class="stay-property stay-property--hotel" id="hotelove">
            <div class="stay-property__photos stay-image-deck" data-image-deck>
                <img class="is-active" src="img/highres/hotel-room-wide.jpg" alt="Hotelový pokoj s dřevěnou podlahou a balkonem" width="1280" height="915" fetchpriority="high">
                <img src="img/highres/hotel-double-bed.jpg" alt="Interiér hotelového pokoje Kollerhof" width="1280" height="913" loading="lazy">
                <img src="img/highres/hotel-bedroom-warm.jpg" alt="Pokoj v hlavní budově hotelu" width="1280" height="915" loading="lazy">
                <div class="stay-deck-tools"><button type="button" data-deck-prev aria-label="Předchozí fotografie"><?= icon('chevron-left') ?></button><span data-deck-count aria-live="off">1 / 3</span><button type="button" data-deck-next aria-label="Další fotografie"><?= icon('chevron-right') ?></button></div>
            </div>
            <div class="stay-property__body">
                <h2><a href="ubytovani-hotel.php">Hotelové pokoje</a></h2>
                <p>Pokoje pro jednoho, dva i rodinu. Restaurace a sauna přímo v hlavní budově.</p>
                <ul class="stay-inline-facts"><li>1–4 hosté</li><li>Vlastní koupelna</li><li>Snídaně v ceně</li></ul>
                <a class="kh-button" href="ubytovani-hotel.php">Prohlédnout hotelové pokoje</a>
            </div>
        </article>
        <article class="stay-property stay-property--pension" id="penzion">
            <div class="stay-property__photos stay-image-deck" data-image-deck>
                <img class="is-active" src="img/highres/guesthouse-room-portrait.jpg" alt="Podkrovní pokoj penzionu Kollerhof s dřevěným obložením" width="960" height="1280">
                <img src="img/highres/guesthouse-room-detail.jpg" alt="Vybavení pokoje penzionu Kollerhof" width="1280" height="960" loading="lazy">
                <div class="stay-deck-tools"><button type="button" data-deck-prev aria-label="Předchozí fotografie"><?= icon('chevron-left') ?></button><span data-deck-count aria-live="off">1 / 2</span><button type="button" data-deck-next aria-label="Další fotografie"><?= icon('chevron-right') ?></button></div>
            </div>
            <div class="stay-property__body">
                <h2><a href="penzion.php">Penzion Kollerhof</a></h2>
                <p>Čtyři dvoulůžkové pokoje v samostatném domě, kousek od hotelu.</p>
                <ul class="stay-inline-facts"><li>8 lůžek celkem</li><li>Vlastní koupelna</li><li>Vlastní parkování</li></ul>
                <a class="kh-button" href="penzion.php">Prohlédnout penzion</a>
            </div>
        </article>
    </div>
</section>

<section class="stay-overview" id="vyber-pokoje" aria-labelledby="overview-title">
    <div class="stay-shell">
        <header class="stay-section-heading"><h2 id="overview-title">Vyberte si podle sebe.</h2><p>Snídaně formou bufetu a parkování jsou součástí každého pobytu.</p></header>
        <div class="stay-comparison">
            <?php foreach ([
                ['Jednolůžkový pokoj', '1 host', 'Balkon, vlastní sprcha a WC', 'ubytovani-hotel.php#jednoluzkovy-pokoj', ''],
                ['Dvoulůžkový pokoj', '2 hosté', 'Balkon, možnost přistýlky', 'ubytovani-hotel.php#dvouluzkove', ''],
                ['Rodinný pokoj / apartmán', 'Až 4 hosté', 'Dvě oddělené ložnice, společná koupelna', 'ubytovani-hotel.php#rodinny-pokoj', 'rodinny'],
                ['Pokoj v penzionu', '2 hosté', 'Samostatný dům v areálu, vlastní koupelna', 'penzion.php', ''],
            ] as [$title, $capacity, $description, $href, $anchor]): ?>
            <a class="stay-comparison__row" href="<?= e($href) ?>"<?= $anchor !== '' ? ' id="' . e($anchor) . '"' : '' ?>>
                <h3><?= e($title) ?></h3><span class="stay-comparison__capacity"><?= e($capacity) ?></span><span class="stay-comparison__description"><?= e($description) ?></span><span class="stay-comparison__link">Detail pokoje</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="stay-assistance stay-shell" id="poradime">
    <div class="stay-assistance__photo"><img src="img/highres/balcony-view.jpg" alt="Výhled z balkonu Kollerhofu do šumavského údolí" width="1536" height="2048" loading="lazy"></div>
    <div class="stay-assistance__copy"><h2>Najdeme pokoj<br>pro váš pobyt.</h2><p>Napište nám termín a počet hostů. Doporučíme vhodné ubytování a potvrdíme cenu vašeho pobytu.</p><a class="kh-button" href="rezervace.php">Nezávazně poptat pobyt</a><a class="stay-telephone" href="tel:+420376390113">+420 376 390 113</a></div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>