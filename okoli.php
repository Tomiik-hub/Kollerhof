<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Výlety a okolí – Hotel Kollerhof, Šumava';
$pageDescription = 'Výlety ze Šumavy do Bavorska do 100 km autem. Jezera, pěší trasy, bazény, rodinné atrakce a hrady s filtry podle počasí, chůze a dopravy.';
$currentPage = 'okoli';
$pageStyles = ['okoli'];
require_once __DIR__ . '/includes/header.php';

$places = require __DIR__ . '/includes/outdoor-data.php';
$categories = [
    'pesky' => 'Pěšky do přírody', 'jezera' => 'Jezera a vodopády',
    'bazeny' => 'Bazény a aquaparky', 'atrakce' => 'Rodinné atrakce',
    'deti' => 'S dětmi', 'destive' => 'Déšť & indoor',
    'pamatky' => 'Hrady a města', 'bavorsko' => 'Bavorsko',
    'kolo' => 'Kolo & bikepark', 'zima' => 'Lyže & zima',
];
$chips = ['deti' => 'S dětmi', 'celodenni' => 'Na celý den', 'zima' => 'Zimní program'];
$counts = ['all' => count($places)];
foreach ($categories as $slug => $label) { $counts[$slug] = 0; }
foreach ($places as $p) {
    foreach ($p['filters'] as $f) { if (isset($counts[$f])) { $counts[$f]++; } }
}
function ok_search_blob(array $p, array $categories): string
{
    $parts = [$p['title'], $p['short'], $p['gateway']];
    foreach ($p['filters'] as $f) { $parts[] = $categories[$f] ?? ''; }
    foreach ($p['tags'] as $tag) { $parts[] = $tag; }
    return mb_strtolower(implode(' ', $parts), 'UTF-8');
}
function ok_distance(array $p): string
{
    if ((float) $p['driveKm'] === 0.0) {
        return kh_t($p['gateway'] === 'Přímo v hotelu' ? 'Přímo v hotelu' : 'Start v Hamrech');
    }
    return str_replace('{km}', (string) $p['driveKm'], kh_t('cca {km} km autem'));
}
function ok_rain(string $rain): string
{
    return ['indoor' => 'Uvnitř za deště', 'mixed' => 'Část programu uvnitř', 'outdoor' => 'Venkovní program'][$rain] ?? '';
}
function ok_transport(string $transport): string
{
    return ['walk' => 'Bez auta od hotelu', 'transit' => 'Dostupné vlakem', 'car' => 'Auto doporučeno'][$transport] ?? '';
}
$photoCredits = [
    'cerne-jezero' => ['author' => 'Lubor Ferenc', 'source' => 'https://commons.wikimedia.org/wiki/File:%C5%A0umava_-_%C4%8Cern%C3%A9_jezero_(2).jpg', 'version' => '4.0'],
    'ostry' => ['author' => 'Krabat77', 'source' => 'https://commons.wikimedia.org/wiki/File:Velk%C3%BD_Ostr%C3%BD_-_panorama_1.jpg', 'version' => '3.0'],
    'bila-strz' => ['author' => 'Krabat77', 'source' => 'https://commons.wikimedia.org/wiki/File:B%C3%ADl%C3%A1_str%C5%BE_2.JPG', 'version' => '3.0'],
];
$verifiedImages = [
    'cerne-jezero' => 'img/okoli/cerne-jezero.webp',
    'ostry' => 'img/okoli/ostry-panorama.webp',
    'bila-strz' => 'img/okoli/bila-strz.webp',
    'restaurace-kollerhof' => 'img/highres/restaurant-room.jpg',
];
foreach ($places as &$place) {
    $place['image'] = $verifiedImages[$place['id']] ?? null;
    if (isset($photoCredits[$place['id']])) { $place['photoCredit'] = $photoCredits[$place['id']]; }
    if ($place['id'] === 'bila-strz') {
        $place['whatToDo'] = ['Dojít po značené cestě k vyhlídce na vodopád', 'Pozorovat kaskády Bílého potoka'];
    }
}
unset($place);
$recommendedIds = ['cerne-jezero', 'ostry', 'bila-strz'];


/** The whole card opens the shared accessible modal; links live only in its inert template. */
function ok_card(array $p, array $categories, bool $featured = false): void
{
    $mapUrl = 'https://mapy.com/cs/?q=' . rawurlencode($p['gateway'] === 'Hamry u hotelu' ? $p['title'] . ' Hamry' : $p['title']);
    $catLabel = $categories[$p['category']] ?? '';
    $titleId = ($featured ? 'ok-feature-' : 'ok-place-') . $p['id'];
    ?>
    <article class="okcard <?= $featured ? 'okcard--feature kh-reveal' : 'okcard--row' ?>"
        role="button" tabindex="0" data-okmodal-open aria-haspopup="dialog" aria-controls="okoli-modal" aria-labelledby="<?= e($titleId) ?>"
        data-place-id="<?= e($p['id']) ?>" data-categories="<?= e(implode(' ', $p['filters'])) ?>" data-chips="<?= e(implode(' ', $p['chips'])) ?>"
        data-search="<?= e(ok_search_blob($p, $categories)) ?>" data-drive-km="<?= e((string) $p['driveKm']) ?>"
        data-walk-km="<?= $p['walkKm'] !== null ? e((string) $p['walkKm']) : '' ?>" data-walk-kind="<?= e($p['walkKind']) ?>"
        data-rain="<?= e($p['rain']) ?>" data-transport="<?= e($p['transport']) ?>">
        <?php if ($featured && !empty($p['image'])): ?>
            <div class="okcard__media"><img class="okcard__img" src="<?= e($p['image']) ?>" alt="<?= e($p['id'] === 'ostry' ? 'Výhled z Velkého Ostrého na šumavské hřebeny' : $p['title']) ?>" width="1600" height="1070" loading="lazy"></div>
        <?php elseif (!$featured): ?>
            <span class="okcard__symbol" aria-hidden="true"><?= icon($p['icon'] ?? 'mountain', 'icon') ?></span>
        <?php endif; ?>
        <div class="okcard__body">
            <span class="okcard__cat"><?= e($catLabel) ?></span>
            <h3 class="okcard__title" id="<?= e($titleId) ?>"><?= e($p['title']) ?></h3>
            <p class="okcard__short"><?= e($p['short']) ?></p>
            <div class="okcard__conditions"><span><?= e(ok_rain($p['rain'])) ?></span><span><?= e(ok_transport($p['transport'])) ?></span></div>
        </div>
        <div class="okcard__aside">
            <p class="okcard__distance"><?= icon($p['driveKm'] ? 'car' : 'map-pin', 'icon') ?><span><?= e(ok_distance($p)) ?></span></p>
            <p class="okcard__walk"><?= icon('mountain', 'icon') ?><span><?= e($p['walkLabel']) ?></span></p>
            <span class="okcard__open" aria-hidden="true"><?= icon('plus', 'icon') ?></span>
        </div>
        <template class="okcard__tpl">
            <p class="okmodal__lead"><?= e($p['why']) ?></p>
            <dl class="okmodal__facts">
                <div><dt>Od hotelu</dt><dd><?= e(ok_distance($p)) ?></dd></div>
                <div><dt>Nástupní místo</dt><dd><?= e($p['gateway']) ?></dd></div>
                <div><dt>Pěší část</dt><dd><?= e($p['walkLabel']) ?></dd></div>
                <div><dt>Počasí</dt><dd><?= e(ok_rain($p['rain'])) ?></dd></div>
                <div class="okmodal__facts-wide"><dt>Doprava</dt><dd><?= e($p['transportNote']) ?></dd></div>
                <div><dt>Náročnost</dt><dd><?= e($p['difficulty']) ?></dd></div>
                <div><dt>Sezóna</dt><dd><?= e($p['bestSeason']) ?></dd></div>
            </dl>
            <?php if (!empty($p['whatToDo'])): ?>
                <h3 class="okmodal__h">Co tam dělat</h3>
                <ul class="okmodal__do"><?php foreach ($p['whatToDo'] as $d): ?><li><?= icon('check', 'icon') ?><span><?= e($d) ?></span></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <?php if (!empty($p['tips'])): ?><p class="okcard__tip"><?= e($p['tips']) ?></p><?php endif; ?>
            <?php if (!empty($p['warning'])): ?><p class="okcard__warn"><?= e($p['warning']) ?></p><?php endif; ?>
            <p class="okmodal__estimate">Dojezd autem je orientační a vede k uvedenému nástupnímu místu. Pěší kilometry patří popsané trase; délka návštěvy areálu je na vás.</p>
            <div class="okmodal__links">
                <a class="kh-link" href="<?= e($mapUrl) ?>" target="_blank" rel="noopener noreferrer">Zobrazit místo na mapě</a>
                <a class="kh-link" href="<?= e($p['officialUrl']) ?>"<?= strpos($p['officialUrl'], 'http') === 0 ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>Oficiální web a aktuální provoz</a>
            </div>
            <?php if (!empty($p['photoCredit']) && $featured): $credit = $p['photoCredit']; ?>
                <p class="ok-photo-credit">Foto: <a href="<?= e($credit['source']) ?>" target="_blank" rel="noopener noreferrer"><?= e($credit['author']) ?></a> · <a href="https://creativecommons.org/licenses/by-sa/<?= e($credit['version']) ?>/" target="_blank" rel="noopener noreferrer">CC BY-SA <?= e($credit['version']) ?></a> · zmenšeno, výřez při zobrazení</p>
            <?php endif; ?>
            <div class="okmodal__cta"><a class="kh-button" href="rezervace.php">Rezervovat pobyt</a><a class="kh-link" href="restaurace.php">Restaurace</a></div>
        </template>
    </article>
    <?php
}
?>

<section class="ok-arrival kh-shell" aria-labelledby="ok-title">
    <div class="ok-arrival__heading"><p class="ok-label">Váš průvodce okolím</p><h1 id="ok-title">Šumava. Zblízka.</h1></div>
    <figure class="ok-arrival__landscape">
        <img src="img/okoli/ostry-panorama.webp" alt="Lesnaté šumavské hřebeny při pohledu z Velkého Ostrého" width="2400" height="739" fetchpriority="high">
        <figcaption><?= icon('map-pin', 'icon') ?><span>Výhled z Velkého Ostrého</span></figcaption>
    </figure>
    <div class="ok-arrival__bottom"><p>Za jezery, na hřebeny i přes hranici. Z Hamrů máte každý den kam vyrazit.</p><a class="kh-button" href="#pruvodce">Najít svůj výlet</a></div>
</section>

<section class="ok-discover kh-shell kh-section" aria-labelledby="ok-discover-title">
    <header class="ok-section-head kh-reveal"><p class="ok-label">Tři místa na začátek</p><h2 id="ok-discover-title">K vodě. Do lesa. Nad všechno.</h2></header>
    <div class="ok-highlights">
        <?php foreach ($recommendedIds as $id): foreach ($places as $p): if ($p['id'] === $id): ok_card($p, $categories, true); endif; endforeach; endforeach; ?>
    </div>
    <div class="ok-quick"><span>Podle dnešního plánu</span>
        <button type="button" data-outdoor-quick="rain"><?= icon('building', 'icon') ?><span>Když prší</span></button>
        <button type="button" data-outdoor-quick="pools"><?= icon('waves', 'icon') ?><span>Do bazénu</span></button>
        <button type="button" data-outdoor-quick="walk"><?= icon('trees', 'icon') ?><span>Bez auta</span></button>
        <button type="button" data-outdoor-quick="family"><?= icon('users', 'icon') ?><span>Den s dětmi</span></button>
    </div>
</section>

<section class="ok-guide" id="pruvodce" data-outdoor-guide aria-labelledby="ok-guide-title"
    data-count-template="<?= e(kh_t('Zobrazená místa: {shown} z {total}')) ?>">
    <div class="kh-shell">
        <header class="ok-guide__heading"><div><p class="ok-label">Česko i Bavorsko · do 100 km autem</p><h2 id="ok-guide-title">Kam dnes vyrazíte?</h2></div><p>Vyberte počasí, délku chůze a dopravu. Každý výlet otevřete kliknutím na celý řádek.</p></header>
        <form class="ok-controls" data-outdoor-form role="search" aria-label="Vyhledávání a parametry výletu">
            <div class="ok-controls__search">
                <label class="sr-only" for="okoli-search">Hledat místo nebo aktivitu</label>
                <div class="oksearch"><?= icon('search', 'icon oksearch__icon') ?><input class="oksearch__input" type="search" id="okoli-search" name="q" placeholder="Jezero, bazén, hrad nebo třeba bobová dráha" autocomplete="off"></div>
                <button type="reset" class="ok-reset" data-outdoor-reset>Zrušit filtry</button>
            </div>
            <details class="ok-advanced" data-outdoor-advanced>
                <summary>
                    <span class="ok-advanced__title">Upřesnit výlet</span>
                    <span class="ok-advanced__hint">Počasí, chůze, doprava a vzdálenost</span>
                    <span class="ok-advanced__count" data-outdoor-active-count data-label-template="<?= e(kh_t('Aktivní filtry: {count}')) ?>" hidden></span>
                    <span class="ok-advanced__toggle" aria-hidden="true"></span>
                </summary>
                <div class="ok-advanced__body">
                <div class="ok-parameters">
                <label><span>Počasí</span><select name="rain" data-outdoor-param="rain"><option value="all">Jakékoliv počasí</option><option value="indoor">Uvnitř za deště</option><option value="mixed">Část programu uvnitř</option><option value="outdoor">Venkovní program</option></select></label>
                <label><span>Pěší část</span><select name="walk" data-outdoor-param="walk"><option value="all">Libovolná délka</option><option value="short">Trasa do 3 km</option><option value="medium">Trasa nad 3 do 8 km</option><option value="long">Trasa nad 8 km</option><option value="venue">Areál bez pěšího výletu</option><option value="flexible">Dle zvolené trasy</option><option value="sport">Kolo nebo zimní sport</option></select></label>
                <label><span>Doprava</span><select name="transport" data-outdoor-param="transport"><option value="all">Všechny možnosti</option><option value="walk">Bez auta od hotelu</option><option value="transit">Dostupné vlakem</option><option value="car">Auto doporučeno</option></select></label>
                <label><span>Vzdálenost od hotelu</span><select name="distance" data-outdoor-param="distance"><option value="100">Do 100 km autem</option><option value="25">Do 25 km autem</option><option value="50">Do 50 km autem</option><option value="75">Do 75 km autem</option></select></label>
                </div>
                <div class="okchips" role="group" aria-label="Další filtry"><?php foreach ($chips as $slug => $label): ?><button class="okchip" type="button" data-chip="<?= e($slug) ?>" aria-pressed="false"><?= e($label) ?></button><?php endforeach; ?></div>
                <p class="ok-advanced__note">Filtry se kombinují. Kilometry autem jsou orientační dojezdy k nástupnímu místu, zaokrouhlené na 5 km.</p>
                </div>
            </details>
        </form>
        <div class="ok-guide__layout">
            <aside class="okbar" aria-label="Kategorie výletů">
                <div class="okfilter" role="group" aria-label="Filtrovat výlety podle typu">
                    <button class="okfilter__btn is-active" type="button" data-filter="all" aria-pressed="true"><span>Všechny výlety</span><span class="okfilter__num"><?= (int) $counts['all'] ?></span></button>
                    <?php foreach ($categories as $slug => $label): ?><button class="okfilter__btn" type="button" data-filter="<?= e($slug) ?>" aria-pressed="false"><span><?= e($label) ?></span><span class="okfilter__num"><?= (int) $counts[$slug] ?></span></button><?php endforeach; ?>
                </div>
            </aside>
            <div class="ok-guide__results">
                <div class="ok-results-toolbar"><p class="okfilter__count" role="status" aria-live="polite" aria-atomic="true"></p><label class="ok-sort"><span>Řazení</span><select data-outdoor-sort><option value="recommended">Náš výběr</option><option value="distance">Nejblíž hotelu</option><option value="name">Podle názvu</option></select></label></div>
                <div class="okgrid" data-outdoor-grid><?php foreach ($places as $p): ok_card($p, $categories); endforeach; ?></div>
                <div class="okmore"><button class="kh-button" type="button" data-outdoor-more hidden>Zobrazit další tipy</button></div>
                <div class="okempty" hidden role="status"><p>Pro zadané filtry jsme nic nenašli. Zkuste upravit hledání nebo zvolit jinou kategorii.</p><button type="button" class="kh-link" data-outdoor-clear>Vymazat všechny filtry</button></div>
            </div>
        </div>
        <details class="ok-method"><summary>Jak číst vzdálenosti a plánovat cestu</summary><div>
            <p>Dojezdy vycházejí z automobilových tras od Hotelu Kollerhof, Hamry 29, k uvedenému nástupnímu místu. Jsou orientační, zaokrouhlené nahoru po 5 km a mohou se změnit podle zvolené trasy a uzavírek.</p>
            <p>Pěší délky přebíráme z popsaných tras provozovatelů a národních parků. U každé uvádíme, zda jde o okruh, cestu jedním směrem nebo přístup. U měst, sportů a areálů bez pevné pěší trasy délku nevymýšlíme.</p>
            <p>Vlakové tipy počítají s přístupem na stanici Hamry–Hojsova Stráž a případnými přestupy. Spojení a návrat ověřte pro konkrétní den. Označení počasí rozlišuje vnitřní, smíšený a venkovní program.</p>
            <p>Podklady ověřeny 29. 9. 2026. Aktuální provoz, uzavírky, vstupné a podmínky pro děti najdete na oficiálním webu v detailu výletu.</p>
            <p class="ok-method__sources"><a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">Mapová data © OpenStreetMap</a> · <a href="https://project-osrm.org/" target="_blank" rel="noopener noreferrer">Výpočet silničních tras OSRM</a></p>
        </div></details>
    </div>
</section>

<div class="okmodal" id="okoli-modal" aria-hidden="true">
    <div class="okmodal__overlay" data-okmodal-close></div>
    <div class="okmodal__dialog" role="dialog" aria-modal="true" aria-labelledby="okmodal-title" tabindex="-1">
        <button class="okmodal__close" type="button" data-okmodal-close aria-label="Zavřít detail"><?= icon('x', 'icon') ?></button>
        <div class="okmodal__media" hidden></div>
        <div class="okmodal__head"><span class="okmodal__cat" hidden></span><h2 class="okmodal__title" id="okmodal-title"></h2></div>
        <div class="okmodal__body" id="okmodal-body" data-lenis-prevent></div>
    </div>
</div>

<section class="ok-return kh-shell kh-reveal" aria-labelledby="ok-return-title">
    <div><p class="ok-label">Po návratu</p><h2 id="ok-return-title">A pak už jen prostřený stůl.</h2><p>Po dni venku přijde domácí večeře a klidná noc u lesa.</p></div>
    <div class="ok-return__links"><a class="kh-button" href="restaurace.php">Do restaurace</a><a class="kh-link" href="rezervace.php">Zůstat na Šumavě</a></div>
</section>
<details class="ok-credits kh-shell"><summary>Autoři fotografií okolí</summary><div>
    <p>Fotografie jsou zmenšené a při zobrazení oříznuté. Jejich upravené verze jsou k dispozici pod stejnými licencemi.</p>
    <ul><?php foreach ($photoCredits as $id => $credit): ?><li><a href="<?= e($credit['source']) ?>" target="_blank" rel="noopener noreferrer"><?= e(['cerne-jezero'=>'Černé jezero', 'ostry'=>'Výhled z Ostrého', 'bila-strz'=>'Bílá Strž'][$id]) ?> — <?= e($credit['author']) ?></a>, <a href="https://creativecommons.org/licenses/by-sa/<?= e($credit['version']) ?>/" target="_blank" rel="noopener noreferrer">CC BY-SA <?= e($credit['version']) ?></a></li><?php endforeach; ?></ul>
</div></details>
<script src="assets/js/outdoor.js?v=<?= (int) filemtime(__DIR__ . '/assets/js/outdoor.js') ?>" defer></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
