<?php
declare(strict_types=1);
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/language.php';
$pageTitle = $pageTitle ?? 'Hotel Kollerhof – Hamry, Šumava';
$pageDescription = $pageDescription ?? 'Horský hotel v Hamrech na Šumavě. Pokoje s výhledem, domácí kuchyně a příroda hned za dveřmi.';
$currentPage = $currentPage ?? 'index';
$pageStyles = $pageStyles ?? [];
$menuItems = ['index'=>['Domů','index.php'],'ubytovani'=>['Ubytování','ubytovani.php'],'restaurace'=>['Restaurace','restaurace.php'],'akce'=>['Akce','akce.php'],'sauna'=>['Sauna','sauna.php'],'okoli'=>['Okolí','okoli.php'],'galerie'=>['Galerie','galerie.php'],'revir'=>['Revír','revir.php']];
$cssFiles = array_merge(['base','components','responsive','ui','forest','studio'], $pageStyles);
ob_start('kh_translate_html');
?>
<!DOCTYPE html>
<html lang="<?= e($khLanguage) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#173D2D">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&display=swap">
<?php foreach ($cssFiles as $css): ?>
<link rel="stylesheet" href="assets/css/<?= e($css) ?>.css?v=<?= filemtime(__DIR__ . '/../assets/css/' . $css . '.css') ?>">
<?php endforeach; ?>
</head>
<body class="<?= e('page-' . $currentPage) ?>">
<a class="skip-link" href="#main">Přeskočit na obsah</a>
<header class="header" id="header">
<div class="kh-shell header__inner">
<a class="logo" href="index.php" aria-label="Hotel Kollerhof – domů"><span class="logo__crest" aria-hidden="true"></span><span class="logo__text"><span class="logo__name">Kollerhof<span class="logo__dot">.</span></span><span class="logo__sub">HOTEL · HAMRY · ŠUMAVA</span></span></a>
<nav class="header__nav" aria-label="Rychlá navigace">
<?php foreach (['ubytovani','restaurace','akce','galerie'] as $key): ?>
<a href="<?= e($menuItems[$key][1]) ?>"<?= $currentPage === $key ? ' aria-current="page"' : '' ?>><?= e($menuItems[$key][0]) ?></a>
<?php endforeach; ?>
</nav>
<div class="header__actions">
<details class="language-select">
<summary aria-label="Vybrat jazyk"><span><?= ['cs'=>'CZ','de'=>'DE','en'=>'EN','ru'=>'RU'][$khLanguage] ?></span><?= icon('chevron-down','icon') ?></summary>
<div class="language-select__options" aria-label="Jazyky">
<?php foreach (['cs'=>'Čeština','de'=>'Deutsch','en'=>'English','ru'=>'Русский'] as $code=>$label): ?>
<a href="<?= e(kh_language_url($code)) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>"<?= $khLanguage === $code ? ' aria-current="true"' : '' ?> translate="no"><?= e($label) ?><small><?= strtoupper($code === 'cs' ? 'cz' : $code) ?></small></a>
<?php endforeach; ?>
</div>
</details>
<a class="kh-button header__booking" href="rezervace.php">Rezervovat pobyt</a>
<button class="menu-toggle" id="menu-toggle" type="button" aria-expanded="false" aria-controls="navmenu" aria-label="Otevřít menu"><span class="menu-toggle__label">Menu</span><span class="menu-toggle__bars" aria-hidden="true"><i></i><i></i></span></button>
</div>
</div>
</header>
<div class="navmenu" id="navmenu" role="dialog" aria-modal="true" aria-label="Menu hotelu" aria-hidden="true" inert>
<div class="menu-landscape" aria-hidden="true"><video class="menu-landscape__video" data-menu-video data-src="assets/video/deer-loop.mp4" muted loop playsinline preload="none" poster="assets/video/deer-preview.jpg"></video></div>
<div class="navmenu__inner" data-lenis-prevent><div class="kh-shell navmenu__grid">
<div class="navmenu__head"><span class="navmenu__brand">Kollerhof.</span><button class="navmenu__close" id="navmenu-close" type="button" aria-label="Zavřít menu"><?= icon('x','icon') ?></button></div>
<div class="menu-composition">
<nav class="navmenu__nav" aria-label="Hlavní navigace"><ul class="navmenu__list">
<?php foreach ($menuItems as $key=>[$label,$href]): ?>
<li class="navmenu__item"><a class="navmenu__link <?= $currentPage === $key ? 'is-active' : '' ?>" href="<?= e($href) ?>"<?= $currentPage === $key ? ' aria-current="page"' : '' ?>><span class="navmenu__label"><?= e($label) ?></span></a></li>
<?php endforeach; ?>
</ul></nav>
</div>
<div class="navmenu__foot"><div class="navmenu__contact"><a href="tel:+420376390113">+420 376 390 113</a><span>Hamry na Šumavě 29</span></div><div class="navmenu__actions"><a href="kontakt.php" class="kh-button kh-button--glass">Kontakt a cesta k nám</a><a href="rezervace.php" class="kh-button kh-button--light">Rezervovat pobyt</a></div></div>
</div></div>
</div>
<main id="main">
