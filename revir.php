<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Náš revír – Hotel Kollerhof, Šumava';
$pageDescription = 'Šumavská příroda a myslivecká tradice. Zvěřina z vlastního revíru v kuchyni Hotelu Kollerhof.';
$currentPage = 'revir';
$pageStyles = ['revir'];
require_once __DIR__ . '/includes/header.php';
?>
<section class="revir-hero"><img src="img/fotky/prehrada.jpg" alt="Hluboké lesy v okolí Hamrů na Šumavě" width="1000" height="750" fetchpriority="high"><div class="kh-shell"><span class="kh-label">Lovecký revír Kollerhof</span><h1>S krajinou<br>jsme spojení.</h1></div></section>
<section class="kh-section kh-shell revir-story"><div><h2 class="kh-title">Od lesa<br>až na talíř.</h2><a class="kh-link" href="restaurace.php">Naše restaurace</a></div><div><p class="kh-lead">Okolní šumavská příroda je součástí Kollerhofu. Obhospodařujeme vlastní lovecký revír a zvěřinu sami zpracováváme pro hotelovou kuchyni.</p><p>Známe její původ. V restauraci ji podáváme jako sezónní speciality, které k tomuto kraji přirozeně patří.</p><div class="revir-contact"><h3>Zajímá vás náš revír?</h3><p>Pro bližší informace se obraťte přímo na hotel.</p><a href="tel:+420376390113">+420 376 390 113</a></div></div></section>
<section class="revir-table"><img src="img/fotky/j%C3%ADdlo/266933676.jpg" alt="Zvěřinová specialita z kuchyně Kollerhofu" width="1000" height="750" loading="lazy"><div><h2>Kousek Šumavy<br>ochutnáte i u nás.</h2><a href="restaurace.php" class="kh-button kh-button--light">Nahlédnout do restaurace</a></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
