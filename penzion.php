<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Penzion Kollerhof – ubytování v Hamrech na Šumavě';
$pageDescription = 'Samostatný penzion v areálu Kollerhofu. Čtyři dvoulůžkové pokoje, celkem osm lůžek, snídaně formou bufetu, vlastní parkování a úschovna kol.';
$currentPage = 'ubytovani';
$pageStyles = ['stay'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="pension-intro stay-shell" aria-labelledby="pension-title">
    <header class="stay-page-heading"><a class="stay-backlink" href="ubytovani.php">Všechno ubytování</a><h1 id="pension-title">Penzion <em>Kollerhof.</em></h1><p>Samostatný dům v areálu hotelu. Čtyři pokoje a zázemí pro váš pobyt.</p></header>
    <div class="pension-catalogue">
        <div class="pension-catalogue__main stay-image-deck" data-image-deck>
            <img class="is-active" src="img/highres/guesthouse-room-wide.jpg" alt="Dvoulůžkový pokoj penzionu Kollerhof" width="1280" height="960" fetchpriority="high">
            <img src="img/highres/guesthouse-room-detail.jpg" alt="Dřevěný interiér pokoje penzionu" width="1280" height="960" loading="lazy">
            <div class="stay-deck-tools"><button type="button" data-deck-prev aria-label="Předchozí fotografie"><?= icon('chevron-left') ?></button><span data-deck-count aria-live="off">1 / 2</span><button type="button" data-deck-next aria-label="Další fotografie"><?= icon('chevron-right') ?></button></div>
        </div>
        <button class="gallery__item stay-gallery-photo pension-catalogue__portrait" type="button" data-caption="Pokoj v penzionu Kollerhof" aria-label="Zvětšit fotografii: Pokoj v penzionu Kollerhof"><img src="img/highres/guesthouse-room-portrait.jpg" alt="Podkrovní pokoj s dřevěným obložením v penzionu" width="960" height="1280"></button>
        <div class="pension-catalogue__summary" id="penzion-pobyt">
            <h2>Vlastní klid,<br>hotel na dosah.</h2>
            <p>Penzion je součástí areálu Kollerhofu. K restauraci i hotelové sauně to máte kousek.</p>
            <dl class="pension-facts"><div><dt>Ubytování</dt><dd>4 dvoulůžkové pokoje</dd></div><div><dt>Celková kapacita</dt><dd>8 lůžek</dd></div><div><dt>V každém pokoji</dt><dd>Vlastní sprcha a WC</dd></div><div><dt>V ceně pobytu</dt><dd>Snídaně a parkování</dd></div></dl>
            <a class="kh-button" href="rezervace.php?room=Penzion%20Kollerhof#formular">Poptat pobyt v penzionu</a>
            <p class="pension-catalogue__note">Cenu a dostupnost potvrdíme podle termínu a délky pobytu.</p>
        </div>
    </div>
</section>

<section class="pension-practical" aria-labelledby="practical-title">
    <div class="stay-shell">
        <header class="stay-section-heading"><h2 id="practical-title">Na pár dní se zabydlet.</h2></header>
        <div class="pension-practical__grid">
            <article><h3>Začít snídaní</h3><p>Snídaně formou bufetu je součástí pobytu. Do restaurace můžete zajít i během dne.</p></article>
            <article><h3>Přijet autem nebo na kole</h3><p>Vlastní parkovací místa jsou v ceně. K dispozici je také úschovna kol.</p></article>
            <article><h3>Vyrazit do okolí</h3><p>Hamry jsou výchozím místem pro poznávání Šumavy, pěšky i na kole.</p><a class="kh-link" href="okoli.php">Prozkoumat okolí</a></article>
        </div>
        <p class="pension-practical__note">Dostupnost dobíjení elektrokol a koloběžek vám potvrdíme před příjezdem.</p>
    </div>
</section>

<section class="stay-endnote"><h2>Udělejte si místo v kalendáři.</h2><p>Termín, počet hostů a pár dní, které budou jen vaše.</p><div><a class="kh-button" href="rezervace.php?room=Penzion%20Kollerhof#formular">Nezávazně poptat penzion</a><a class="kh-link" href="ubytovani-hotel.php">Prohlédnout hotelové pokoje</a></div></section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>