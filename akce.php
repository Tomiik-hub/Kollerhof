<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Akce, oslavy a firemní setkání – Hotel Kollerhof';
$pageDescription = 'Akce až pro 120 hostů na Šumavě. Firemní meetingy, porady, svatby a oslavy v Hotelu Kollerhof. Salónek, domácí kuchyně a ubytování přímo v areálu.';
$currentPage     = 'akce';
$pageStyles      = ['hospitality', 'events-film'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="gathering-arrival kh-shell" aria-labelledby="gathering-title">
    <div class="gathering-arrival__copy">
        <p class="hospitality-label">Firemní setkání · Oslavy · Svatby</p>
        <h1 id="gathering-title">Výjimečné chvíle.<br>Vaši lidé.</h1>
        <p>Sejděte se na Šumavě. U jednoho stolu, s domácí kuchyní a možností zůstat přes noc. Pro firemní setkání i oslavy až se 120 hosty.</p>
        <a class="kh-button kh-button--light" href="rezervace.php#formular-akce"><?= icon('calendar', 'icon') ?><span>Naplánovat setkání</span></a>
        <span class="gathering-arrival__location"><?= icon('map-pin', 'icon') ?>Hotel Kollerhof, Hamry na Šumavě</span>
    </div>
    <figure class="gathering-arrival__image events-slides" data-image-deck data-deck-interval="6200" aria-label="Prostory a společné chvíle v Kollerhofu">
        <img class="is-active" src="img/highres/restaurant-table-portrait.jpg" alt="Dlouhý společný stůl v rustikálním salónku Kollerhofu" width="1536" height="2048" fetchpriority="high">
        <img src="img/highres/restaurant-interior.jpg" alt="Prostřené stoly u oken v restauraci Kollerhofu" width="1280" height="920" loading="lazy" aria-hidden="true">
        <img src="img/fotky/restaurace/svatba2.jpg" alt="Dlouhá slavnostně prostřená tabule pro oslavu v Kollerhofu" width="1024" height="768" loading="lazy" aria-hidden="true">
        <img src="img/highres/restaurant-table.jpg" alt="Společný oběd u stolu v Kollerhofu" width="1280" height="911" loading="lazy" aria-hidden="true">
        <figcaption>Společně je to nejlepší.</figcaption>
        <div class="events-slides__navigation">
            <span class="events-slides__count" data-deck-count aria-hidden="true">01 / 04</span>
            <button type="button" data-deck-prev aria-label="Předchozí fotografie"><?= icon('chevron-left', 'icon') ?></button>
            <button type="button" data-deck-next aria-label="Další fotografie"><?= icon('chevron-right', 'icon') ?></button>
        </div>
    </figure>
</section>

<section class="gathering-essentials kh-shell" aria-label="Zázemí pro vaše setkání">
    <div class="kh-reveal"><?= icon('users', 'icon') ?><p><strong>Až 120 hostů</strong><span>kapacita pro vaše akce</span></p></div>
    <div class="kh-reveal"><?= icon('building', 'icon') ?><p><strong>Salónek s krbem</strong><span>meetingy a menší setkání</span></p></div>
    <div class="kh-reveal"><?= icon('bed-double', 'icon') ?><p><strong>Ubytování v areálu</strong><span>bez večerního odjíždění</span></p></div>
    <div class="kh-reveal"><?= icon('utensils', 'icon') ?><p><strong>Menu po domluvě</strong><span>podle vaší příležitosti</span></p></div>
</section>

<section class="gathering-occasions kh-shell kh-section" aria-labelledby="occasions-title">
    <header class="gathering-occasions__heading kh-reveal">
        <p class="hospitality-label">Každé setkání je jiné</p>
        <h2 class="kh-title" id="occasions-title">Jaká je vaše příležitost?</h2>
        <p>Vyberte, co plánujete. Prostor, menu i pobyt pak společně doladíme.</p>
    </header>
    <div class="gathering-occasions__body">
        <figure class="gathering-occasions__image kh-reveal">
            <img src="img/highres/restaurant-room.jpg" alt="Restaurace a rustikální salónek hotelu Kollerhof" width="576" height="768" loading="lazy">
            <figcaption>Místo, kde můžete být spolu.</figcaption>
        </figure>
        <div class="gathering-accordion kh-reveal">
            <details name="occasion" open>
                <summary><?= icon('building', 'icon') ?><span>Firemní meetingy a setkání</span><span class="gathering-accordion__toggle" aria-hidden="true"></span></summary>
                <div class="gathering-accordion__content">
                    <p>Změňte na chvíli prostředí. Salónek pro meeting, poradu nebo workshop, společný oběd a odpoledne venku. Připravíme zázemí pro menší pracovní setkání i výjezd celého týmu.</p>
                    <ul><li>Firemní meetingy a porady</li><li>Salónek pro školení a workshopy</li><li>Občerstvení podle domluvy</li><li>Ubytování přímo v areálu</li></ul>
                    <a class="kh-link" href="rezervace.php#formular-akce">Domluvit firemní akci</a>
                </div>
            </details>
            <details name="occasion">
                <summary><?= icon('users', 'icon') ?><span>Rodinné oslavy</span><span class="gathering-accordion__toggle" aria-hidden="true"></span></summary>
                <div class="gathering-accordion__content">
                    <p>Narozeniny, výročí nebo setkání, na které už dlouho nebyl čas. Připravíme stůl i menu a vy se můžete věnovat svým hostům.</p>
                    <ul><li>Restaurace a rustikální salónek</li><li>Menu podle vaší domluvy</li><li>Menší uzavřené společnosti</li></ul>
                    <a class="kh-link" href="rezervace.php#formular-akce">Domluvit oslavu</a>
                </div>
            </details>
            <details name="occasion">
                <summary><?= icon('wine', 'icon') ?><span>Komorní svatby</span><span class="gathering-accordion__toggle" aria-hidden="true"></span></summary>
                <div class="gathering-accordion__content">
                    <p>Váš den v klidném horském prostředí. Slavnostní oběd, prostřená tabule a vaši nejbližší. S možností ubytovat svatební hosty přímo u nás.</p>
                    <ul><li>Slavnostní obědy a komorní svatby</li><li>Domácí kuchyně a menu na míru</li><li>Příroda v okolí pro společné fotografie</li></ul>
                    <a class="kh-link" href="rezervace.php#formular-akce">Domluvit svatbu</a>
                </div>
            </details>
        </div>
    </div>
</section>

<section class="gathering-meeting kh-shell kh-reveal" aria-labelledby="meeting-title">
    <div class="gathering-meeting__intro">
        <?= icon('coffee', 'gathering-meeting__icon') ?>
        <h2 id="meeting-title">Z kanceláře na Šumavu.</h2>
        <p>Pracovat, dobře se najíst a mít čas na tým. Takhle může vypadat váš firemní den.</p>
    </div>
    <ol class="gathering-meeting__day">
        <li><span>Dopoledne</span><h3>Meeting v salónku</h3><p>Káva, pracovní setkání, porada nebo workshop.</p></li>
        <li><span>V poledne</span><h3>Společně u stolu</h3><p>Oběd v restauraci a občerstvení podle domluvy.</p></li>
        <li><span>Odpoledne a večer</span><h3>Čas na tým</h3><p>Výlet do okolí, volný program a společná večeře.</p></li>
    </ol>
    <p class="gathering-meeting__note">Ukázkový program. Časy, uspořádání salónku i počet hostů doladíme podle vaší akce.</p>
</section>

<section class="gathering-stay" aria-labelledby="gathering-stay-title">
    <div class="kh-shell gathering-stay__inner">
        <div class="gathering-stay__copy kh-reveal">
            <p class="hospitality-label">Více času spolu</p>
            <h2 id="gathering-stay-title">Večerem to končit nemusí.</h2>
            <p>Nechte si prostor i na další den. Pokoje v hotelu a penzionu, snídaně, procházka do lesa. Z jedné akce může být společný víkend.</p>
            <a class="kh-button" href="ubytovani.php">Prohlédnout ubytování</a>
        </div>
        <a class="gathering-stay__photo kh-reveal" href="ubytovani.php" aria-label="Prohlédnout ubytování v hotelu Kollerhof">
            <img src="img/highres/hotel-night.jpg" alt="Večerní Kollerhof s rozsvícenými okny" width="1024" height="768" loading="lazy">
        </a>
        <div class="gathering-stay__note kh-reveal">
            <p class="hospitality-label">Mezi setkáními</p>
            <p>Lesní cesty, šumavská jezera i výlety do Bavorska. Program pokračuje hned za dveřmi.</p>
            <a class="kh-link" href="okoli.php">Poznat okolí</a>
        </div>
    </div>
</section>

<section class="hospitality-invitation kh-shell hospitality-invitation--events kh-reveal" aria-labelledby="event-invitation-title">
    <div>
        <p class="hospitality-label">Začíná to jednou zprávou</p>
        <h2 id="event-invitation-title">Máte důvod se sejít?</h2>
        <p>Napište nám příležitost, předběžný termín a počet hostů. Ozveme se s konkrétní nabídkou a potvrdíme vhodné uspořádání i kapacitu.</p>
    </div>
    <div class="hospitality-invitation__actions">
        <a class="kh-button" href="rezervace.php#formular-akce"><?= icon('calendar', 'icon') ?><span>Nezávazně poptat akci</span></a>
        <a class="kh-link" href="tel:+420376390113">+420 376 390 113</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
