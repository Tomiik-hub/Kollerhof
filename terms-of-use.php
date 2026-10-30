<?php
declare(strict_types=1);

/**
 * terms-of-use.php – podmínky užívání webu.
 * TODO: Finální znění ověřit právníkem / provozovatelem hotelu.
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Podmínky užívání – Hotel Kollerhof';
$pageDescription = 'Podmínky užívání webových stránek Hotelu Kollerhof.';
$currentPage     = 'terms';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="page-hero__eyebrow">Terms of Use</p>
        <h1 class="page-hero__title">Podmínky užívání</h1>
        <p class="page-hero__lead">Pravidla pro používání webových stránek Hotelu Kollerhof.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- TODO: Finální znění ověřit právníkem / provozovatelem hotelu. -->
        <div class="prose reveal">
            <h2>Podmínky užívání webu</h2>
            <p>
                Tyto podmínky upravují užívání webových stránek Hotelu Kollerhof
                (dále jen „web"). Používáním webu s&nbsp;těmito podmínkami vyjadřujete
                souhlas. Pokud s&nbsp;nimi nesouhlasíte, web prosím nepoužívejte.
            </p>

            <h2>Provozovatel webu</h2>
            <p>
                Provozovatelem webu je ATLANTA WORLD, družstvo, se&nbsp;sídlem
                Tylova 749/38, 301&nbsp;00 Plzeň – Jižní Předměstí, IČO: 27865436.
                Kontaktní e-mail:
                <a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a>,
                telefon <a href="tel:+420376390113">+420&nbsp;376&nbsp;390&nbsp;113</a>.
            </p>

            <h2>Používání webu</h2>
            <p>
                Web slouží k&nbsp;poskytování informací o&nbsp;ubytování, restauraci,
                službách a&nbsp;okolí hotelu a&nbsp;k&nbsp;zasílání nezávazných poptávek.
                Zavazujete se web nevyužívat způsobem, který by narušoval jeho provoz,
                bezpečnost nebo práva dalších uživatelů.
            </p>

            <h2>Dostupnost a změny webu</h2>
            <p>
                Usilujeme o&nbsp;to, aby byl web dostupný a&nbsp;aktuální, nemůžeme však
                zaručit jeho nepřetržitou dostupnost ani bezchybnost. Obsah webu můžeme
                kdykoli upravit, doplnit nebo odstranit bez předchozího upozornění.
            </p>

            <h2>Autorská práva a obsah</h2>
            <p>
                Obsah webu (texty, grafika, struktura) je chráněn autorským právem
                a&nbsp;náleží provozovateli, není-li uvedeno jinak. Bez předchozího
                souhlasu jej nelze kopírovat ani dále šířit pro&nbsp;komerční účely.
            </p>

            <h2>Fotografie a mediální obsah</h2>
            <p>
                Fotografie a&nbsp;videa použité na&nbsp;webu jsou ilustrační a&nbsp;slouží
                k&nbsp;přiblížení atmosféry hotelu a&nbsp;okolí. Skutečný vzhled pokojů
                a&nbsp;prostor se&nbsp;může mírně lišit podle konkrétního termínu a&nbsp;typu
                ubytování.
            </p>

            <h2>Omezení odpovědnosti</h2>
            <p>
                Informace na&nbsp;webu mají informativní charakter. Neodpovídáme za&nbsp;škody
                vzniklé použitím webu nebo spoléháním se&nbsp;na&nbsp;jeho obsah v&nbsp;rozsahu,
                v&nbsp;jakém to umožňují platné právní předpisy.
            </p>

            <h2>Externí odkazy</h2>
            <p>
                Web může obsahovat odkazy na&nbsp;stránky třetích stran. Za&nbsp;jejich obsah
                a&nbsp;dostupnost neodpovídáme a&nbsp;doporučujeme seznámit se&nbsp;s&nbsp;jejich
                vlastními podmínkami.
            </p>

            <h2>Rezervace a poptávky</h2>
            <p>
                Poptávka odeslaná přes formulář je nezávazná a&nbsp;nepředstavuje uzavření
                smlouvy o&nbsp;ubytování. Závaznou se&nbsp;rezervace stává až&nbsp;po&nbsp;našem
                potvrzení dostupnosti a&nbsp;podmínek pro&nbsp;konkrétní termín. Zpracování
                osobních údajů z&nbsp;formuláře popisuje stránka
                <a href="ochrana-osobnich-udaju.php">Ochrana osobních údajů</a>.
            </p>

            <h2>Změny podmínek</h2>
            <p>
                Tyto podmínky můžeme průběžně aktualizovat. Aktuální znění je vždy
                dostupné na&nbsp;této stránce.
            </p>

            <h2>Kontakt</h2>
            <p>
                S&nbsp;dotazy k&nbsp;těmto podmínkám se&nbsp;na&nbsp;nás obraťte na&nbsp;e-mailu
                <a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a>
                nebo telefonu <a href="tel:+420376390113">+420&nbsp;376&nbsp;390&nbsp;113</a>.
            </p>

            <h2>Datum poslední aktualizace</h2>
            <p>27.&nbsp;6.&nbsp;2026</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
