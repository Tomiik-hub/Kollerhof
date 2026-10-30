<?php
declare(strict_types=1);

/**
 * footer.php
 * -----------------------------------------------------------------------------
 * Společná patička: kontakt, navigace, provozovatel, právní odkazy,
 * lightbox galerie a připojení JavaScriptu. (Bez videa.)
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/functions.php';
$year = date('Y');

// Kotvy na sekce úvodu fungují i z podstránek.
$base = (($currentPage ?? 'index') === 'index') ? '' : 'index.php';
?>
</main>

<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__col">
            <a class="logo logo--footer" href="index.php" aria-label="Hotel Kollerhof – domů">
                <?= icon('mountain', 'logo__mark') ?>
                <span class="logo__text">
                    <span class="logo__name">Hotel Kollerhof</span>
                    <span class="logo__sub">Hamry · Šumava</span>
                </span>
            </a>
            <p class="footer__about">
                Klidný horský hotel u lesa v srdci Šumavy. Ubytování, domácí kuchyně,
                zvěřinové speciality a sauna pro odpočinek po výletech.
            </p>
            <div class="footer__social">
                <a class="footer__social-link" href="#" aria-label="Facebook (doplnit odkaz)" rel="noopener">
                    <?= icon('facebook', 'icon') ?>
                </a>
                <a class="footer__social-link" href="#" aria-label="Instagram (doplnit odkaz)" rel="noopener">
                    <?= icon('instagram', 'icon') ?>
                </a>
            </div>
        </div>

        <div class="footer__col">
            <h2 class="footer__title">Kontakt</h2>
            <ul class="footer__list">
                <li><?= icon('map-pin', 'icon') ?><span>Hamry na Šumavě 29, 340 22 Nýrsko</span></li>
                <li><?= icon('phone', 'icon') ?><a href="tel:+420376390113">+420 376 390 113</a></li>
                <li><?= icon('phone', 'icon') ?><a href="tel:+420602257482">+420 602 257 482</a></li>
                <li><?= icon('globe', 'icon') ?><a href="tel:+420724555108">+420 724 555 108 (Deutsch)</a></li>
                <li><?= icon('mail', 'icon') ?><a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h2 class="footer__title">Provozovatel</h2>
            <ul class="footer__list footer__list--plain">
                <li>ATLANTA WORLD, družstvo</li>
                <li>Tylova 749/38</li>
                <li>301 00 Plzeň – Jižní Předměstí</li>
                <li>IČO: 27865436</li>
            </ul>
        </div>
    </div>

    <div class="footer__bar">
        <div class="container footer__bar-inner">
            <p>&copy; <?= e($year) ?> Hotel Kollerhof. Všechna práva vyhrazena.</p>
            <p>
                <a href="terms-of-use.php">Terms of Use</a>
                &nbsp;·&nbsp;
                <a href="ochrana-osobnich-udaju.php">Ochrana osobních údajů</a>
            </p>
        </div>
    </div>
</footer>

<!-- Lightbox pro galerii (pouze obrázky, žádné video) -->
<div class="lightbox" id="lightbox" aria-hidden="true" inert>
    <div class="lightbox__inner" role="dialog" aria-modal="true" aria-label="Náhled fotografie" data-lenis-prevent>
        <button class="lightbox__close" id="lightbox-close" type="button" aria-label="Zavřít náhled">
            <?= icon('x', 'icon') ?>
        </button>
        <button class="lightbox__nav lightbox__prev" id="lightbox-prev" type="button" aria-label="Předchozí fotografie">
            <?= icon('chevron-left', 'icon') ?>
        </button>
        <figure class="lightbox__figure">
            <div class="lightbox__stage" id="lightbox-stage"></div>
            <figcaption class="lightbox__caption" id="lightbox-caption" hidden></figcaption>
        </figure>
        <button class="lightbox__nav lightbox__next" id="lightbox-next" type="button" aria-label="Další fotografie">
            <?= icon('chevron-right', 'icon') ?>
        </button>
    </div>
</div>

<?php
$clientMessages = [
    'Vyplňte prosím jméno a příjmení.', 'Jméno je příliš krátké.', 'Vyplňte prosím e-mail.',
    'Zadejte prosím platný e-mail.', 'Vyplňte prosím telefon.', 'Zadejte prosím platné telefonní číslo.',
    'Vyberte prosím datum příjezdu.', 'Vyberte prosím datum odjezdu.',
    'Datum odjezdu musí být po datu příjezdu.', 'Zadejte prosím počet osob (alespoň 1).',
    'Vyberte prosím možnost.', 'Vyplňte prosím toto pole.',
    'Pro odeslání je nutný souhlas se zpracováním osobních údajů.',
    'Otevřít menu', 'Zavřít menu',
    'Zobrazená místa: {shown} z {total}', 'Zobrazená místa: {total}',
];
$clientTranslations = [];
foreach ($clientMessages as $message) { $clientTranslations[$message] = kh_t($message); }
?>
<script type="application/json" id="kh-translations"><?= json_encode($clientTranslations, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="assets/vendor/lenis/lenis.min.js" defer></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>" defer></script>
<script src="assets/js/studio.js?v=<?= filemtime(__DIR__ . '/../assets/js/studio.js') ?>" defer></script>
<?php if (($currentPage ?? '') === 'index'): ?>
<script src="assets/js/cinematic.js?v=<?= filemtime(__DIR__ . '/../assets/js/cinematic.js') ?>" defer></script>
<?php endif; ?>
<?php if (($currentPage ?? '') === 'okoli'): ?>
<script src="assets/js/immersive.js?v=<?= filemtime(__DIR__ . '/../assets/js/immersive.js') ?>" type="module"></script>
<?php endif; ?>
</body>
</html>
<?php ob_end_flush(); ?>

