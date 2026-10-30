<?php
declare(strict_types=1);

/**
 * ochrana-osobnich-udaju.php – informace o zpracování osobních údajů (GDPR).
 * TODO: Finální právní text ověřit podle skutečných služeb, cookies a procesů hotelu.
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle       = 'Ochrana osobních údajů – Hotel Kollerhof';
$pageDescription = 'Informace o zpracování osobních údajů na webu Hotel Kollerhof podle GDPR.';
$currentPage     = 'privacy';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="page-hero__eyebrow">Soukromí</p>
        <h1 class="page-hero__title">Ochrana osobních údajů</h1>
        <p class="page-hero__lead">Jak nakládáme s&nbsp;údaji, které nám pošlete přes poptávkový formulář.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- TODO: Finální právní text ověřit podle skutečných služeb, cookies a procesů hotelu. -->
        <div class="prose reveal">
            <h2>Ochrana osobních údajů</h2>
            <p>
                Tyto zásady popisují, jaké osobní údaje zpracováváme v&nbsp;souvislosti
                s&nbsp;provozem webu Hotelu Kollerhof a&nbsp;s&nbsp;vyřizováním poptávek
                odeslaných přes formulář, a&nbsp;jaká máte v&nbsp;souvislosti se&nbsp;zpracováním
                práva. Zpracování probíhá v&nbsp;souladu s&nbsp;nařízením (EU) 2016/679 (GDPR).
            </p>

            <h2>Správce osobních údajů</h2>
            <p>
                Správcem je ATLANTA WORLD, družstvo, se&nbsp;sídlem Tylova 749/38,
                301&nbsp;00 Plzeň – Jižní Předměstí, IČO: 27865436. Kontakt:
                <a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a>,
                <a href="tel:+420376390113">+420&nbsp;376&nbsp;390&nbsp;113</a>.
            </p>

            <h2>Jaké údaje zpracováváme</h2>
            <p>Prostřednictvím poptávkového formuláře můžeme zpracovávat:</p>
            <ul>
                <li>jméno a&nbsp;příjmení,</li>
                <li>e-mail,</li>
                <li>telefon,</li>
                <li>datum příjezdu,</li>
                <li>datum odjezdu,</li>
                <li>počet osob,</li>
                <li>typ ubytování,</li>
                <li>obsah zprávy,</li>
                <li>IP adresa / technické údaje kvůli bezpečnosti formuláře.</li>
            </ul>

            <h2>Za jakým účelem údaje zpracováváme</h2>
            <p>
                Údaje zpracováváme za&nbsp;účelem vyřízení vaší poptávky a&nbsp;komunikace
                o&nbsp;ní, zajištění bezpečnosti webu a&nbsp;formuláře (ochrana proti spamu
                a&nbsp;zneužití) a&nbsp;případně plnění právních povinností.
            </p>

            <h2>Právní základ zpracování</h2>
            <ul>
                <li>jednání o&nbsp;smlouvě / vyřízení poptávky na&nbsp;vaši žádost,</li>
                <li>oprávněný zájem na&nbsp;zabezpečení webu a&nbsp;ochraně proti spamu,</li>
                <li>plnění právních povinností, pokud vzniknou,</li>
                <li>souhlas u&nbsp;netechnických cookies, pokud budou použity.</li>
            </ul>

            <h2>Doba uchování údajů</h2>
            <p>
                Údaje z&nbsp;poptávky uchováváme po&nbsp;dobu nezbytnou k&nbsp;jejímu vyřízení
                a&nbsp;navazující komunikaci, případně po&nbsp;dobu vyžadovanou právními
                předpisy. Poté je odstraníme nebo anonymizujeme.
            </p>

            <h2>Komu mohou být údaje předány</h2>
            <p>
                Údaje nepředáváme třetím stranám pro&nbsp;jejich vlastní účely. Mohou být
                zpřístupněny pouze zpracovatelům, kteří nám pomáhají s&nbsp;provozem
                (např. poskytovatel e-mailu / hostingu), a&nbsp;to v&nbsp;nezbytném rozsahu.
            </p>

            <h2>Zpracovatelé a služby třetích stran</h2>
            <p>
                K&nbsp;doručení poptávky využíváme poskytovatele e-mailové a&nbsp;hostingové
                služby. Web načítá webová písma z&nbsp;Google Fonts. Tito poskytovatelé
                mohou zpracovávat technické údaje (např. IP adresu) v&nbsp;roli zpracovatele
                nebo samostatného správce dle vlastních podmínek.
            </p>

            <h2>Cookies</h2>
            <p>
                Web v&nbsp;současnosti používá pouze technické cookies nezbytné pro&nbsp;jeho
                fungování a&nbsp;bezpečnost formuláře (např. relace a&nbsp;ochrana proti CSRF).
                Tyto cookies nevyžadují souhlas. Analytické ani marketingové (netechnické)
                cookies nespouštíme; pokud by v&nbsp;budoucnu byly nasazeny, vyžádáme si
                předem váš souhlas prostřednictvím cookie lišty.
            </p>

            <h2>Práva subjektu údajů</h2>
            <p>Máte právo na:</p>
            <ul>
                <li>přístup ke&nbsp;svým údajům,</li>
                <li>opravu nepřesných údajů,</li>
                <li>výmaz a&nbsp;omezení zpracování,</li>
                <li>vznesení námitky proti zpracování z&nbsp;oprávněného zájmu,</li>
                <li>přenositelnost údajů,</li>
                <li>odvolání souhlasu, pokud je zpracování na&nbsp;souhlasu založeno.</li>
            </ul>

            <h2>Právo podat stížnost u ÚOOÚ</h2>
            <p>
                Pokud máte za&nbsp;to, že zpracování vašich údajů není v&nbsp;pořádku, můžete
                podat stížnost u&nbsp;Úřadu pro&nbsp;ochranu osobních údajů (ÚOOÚ),
                Pplk. Sochora 27, 170&nbsp;00 Praha 7, <a href="https://www.uoou.cz" rel="noopener">www.uoou.cz</a>.
            </p>

            <h2>Zabezpečení údajů</h2>
            <p>
                Web používá technická a&nbsp;organizační opatření na&nbsp;ochranu údajů —
                šifrované spojení (HTTPS na&nbsp;produkci), ochranu formuláře proti spamu
                a&nbsp;zneužití a&nbsp;omezení přístupu k&nbsp;údajům.
            </p>

            <h2>Kontakt pro dotazy k osobním údajům</h2>
            <p>
                S&nbsp;dotazy a&nbsp;uplatněním práv se&nbsp;obraťte na&nbsp;e-mail
                <a href="mailto:hotelkollerhof@hotelkollerhof.com">hotelkollerhof@hotelkollerhof.com</a>
                nebo telefon <a href="tel:+420376390113">+420&nbsp;376&nbsp;390&nbsp;113</a>.
            </p>

            <h2>Datum poslední aktualizace</h2>
            <p>27.&nbsp;6.&nbsp;2026</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
