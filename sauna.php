<?php
declare(strict_types=1);

/**
 * sauna.php – detailní stránka sauny a relaxace.
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Sauna a relax – Hotel Kollerhof, Šumava';
$pageDescription = 'Finská sauna s odpočívárnou v Hotelu Kollerhof na Šumavě. Ideální odpočinek po turistice, cyklistice nebo zimním lyžování.';
$currentPage     = 'sauna';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="page-hero__eyebrow">Sauna a relax</p>
        <h1 class="page-hero__title">Odpočiňte si v teple</h1>
        <p class="page-hero__lead">
            Finská sauna, ochlazovací sprcha a klidná atmosféra pro regeneraci po dni
            stráveném v přírodě.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <article class="feature reveal">
            <div class="feature__media">
                <img src="assets/img/sauna.jpg" alt="Sauna v hotelu Kollerhof" loading="lazy" width="900" height="620">
            </div>
            <div class="feature__body">
                <p class="eyebrow"><?= icon('waves', 'icon') ?> Zázemí sauny</p>
                <h2 class="feature__title">Zahřejte se a načerpejte energii</h2>
                <p class="feature__text">
                    Prohřátí v sauně uvolní svaly po náročném dni venku. K dispozici je
                    odpočívárna i šatna, takže máte vše pohodlně na jednom místě.
                </p>
                <ul class="feature__list">
                    <li><?= icon('waves', 'icon') ?>Finská sauna s odpočívárnou a šatnou</li>
                    <li><?= icon('shield-check', 'icon') ?>K dispozici pro hotelové hosty</li>
                    <li><?= icon('clock', 'icon') ?>Provoz a rezervace po domluvě</li>
                </ul>
                <a class="btn btn--green" href="rezervace.php"><span>Zeptat se na termín</span><?= icon('chevron-right', 'icon') ?></a>
            </div>
        </article>
    </div>
</section>

<section class="banner reveal">
    <div class="container banner__inner">
        <div class="banner__text">
            <p class="eyebrow eyebrow--light"><?= icon('waves', 'icon') ?> Klid a teplo</p>
            <h2 class="section__title section__title--light">Spojte pobyt s odpočinkem v sauně</h2>
            <p class="banner__lead">Rezervujte si pobyt a saunu si domluvíme tak, aby se hodila do vašeho programu.</p>
            <a class="btn btn--primary" href="rezervace.php"><?= icon('calendar', 'icon') ?><span>Rezervovat pobyt</span></a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
