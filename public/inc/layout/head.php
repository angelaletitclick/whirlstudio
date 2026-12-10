<?php
/** @var array $meta  title, description, path, landing(bool), view(string|null) */
$landing = !empty($meta['landing']);
$canonical = SITE_URL . url($meta['path'] ?? '/');
?><!doctype html>
<html lang="<?= e($LANG) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<?php if (STAGING || !empty($meta['noindex'])): ?><meta name="robots" content="noindex<?= STAGING ? ', nofollow' : '' ?>"><?php endif; ?>
<?php if (empty($meta['noindex'])): ?><link rel="canonical" href="<?= e($canonical) ?>"><?php endif; ?>
<?php if (empty($meta['nolang']) && empty($meta['noindex'])): foreach (LANGS as $code => $L): ?>
<link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e(SITE_URL . lang_url($code, $meta['path'] ?? '/')) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(SITE_URL . ($meta['path'] ?? '/')) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(SITE_URL . '/img/' . ($meta['og'] ?? 'ws-13-1400.webp')) ?>">
<meta property="og:locale" content="<?= e(LANGS[$LANG]['locale']) ?>">
<meta name="theme-color" content="#8e1b5f">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/assets/fonts/dm-sans-latin-var.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/barlow-condensed-v13-latin-500.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/theme-bunt.css')) ?>">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LodgingBusiness',
    'name' => 'WhirlStudio Hamburg',
    'url' => SITE_URL,
    'image' => SITE_URL . '/img/' . $GLOBALS['IMG'][$C['hero']['image']][1][2],
    'hasMap' => $C['address']['maps'],
    'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 53.5628, 'longitude' => 10.0245],
    'email' => $C['contact']['email'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $C['address']['street'],
        'postalCode' => $C['address']['zip'],
        'addressLocality' => $C['address']['city'],
        'addressCountry' => 'DE',
    ],
    'checkinTime' => '17:00',
    'checkoutTime' => '10:00',
    'priceRange' => t('price_range', ['price' => eur($C['prices']['from'])]),
    'petsAllowed' => false,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>
<body class="d-<?= e($design) ?><?= $landing ? ' is-landing' : '' ?>"
      data-pixel="<?= e($C['tracking']['meta_pixel_id']) ?>"
      data-gtm="<?= e($C['tracking']['gtm_id'] ?? '') ?>"
      <?php if (!empty($meta['view'])): ?>data-view="<?= e($meta['view']) ?>"<?php endif; ?>>
<a class="skip" href="#main"><?= e(t('skip')) ?></a>

<header class="site-header<?= !empty($meta['solid']) ? ' is-solid' : '' ?>" data-header>
  <div class="wrap site-header__in">
    <a class="logo" href="<?= e(url('/')) ?>" aria-label="<?= e(t('home_aria')) ?>">
      <span class="logo__mark" aria-hidden="true"></span>
    </a>
    <?php
    $path = $meta['path'] ?? '';
    $bookHref = $landing ? '#kalender' : url('/buchen#kalender');
    $cur = fn(string $p) => $path === $p ? ' aria-current="page"' : '';
    ?>
    <nav class="nav" id="nav" aria-label="<?= e(t('nav_aria')) ?>">
      <ul>
        <li class="nav__m"><a href="<?= e(url('/')) ?>"<?= $cur('/') ?>><?= e(t('nav_home')) ?></a></li>
        <?php foreach ($C['audiences'] as $au): ?>
        <li><a href="<?= e(url('/' . $au['slug'])) ?>"<?= $cur('/' . $au['slug']) ?>><?= e($au['nav']) ?></a></li>
        <?php endforeach; ?>
        <?php foreach ($C['studios'] as $st): ?>
        <li><a href="<?= e(url('/' . $st['slug'])) ?>"<?= $cur('/' . $st['slug']) ?>><?= e(t('studio')) ?> <?= e($st['name']) ?></a></li>
        <?php endforeach; ?>
        <li class="nav__m"><a href="<?= e($bookHref) ?>" data-track="InitiateCheckout" data-label="Menü"<?= $cur('/buchen') ?>><?= e($C['book_label']) ?></a></li>
      </ul>
    </nav>
    <div class="site-header__cta">
      <?= book_btn('Header', $bookHref, 'btn--sm') ?>
      <button class="burger" type="button" aria-controls="nav" aria-expanded="false" aria-label="<?= e(t('menu_open')) ?>" data-burger><?= icon('menu') ?></button>
      <?php /* Sprachumschalter oben rechts (Nutzer 03.12.2026) */ ?>
      <div class="lang" data-lang>
        <button class="lang__btn" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="lang-menu" aria-label="<?= e(t('lang_label') . ': ' . LANGS[$LANG]['name']) ?>" data-lang-btn><?= flag($LANG) ?><span><?= e(LANGS[$LANG]['short']) ?></span></button>
        <ul class="lang__menu" id="lang-menu" hidden data-lang-menu>
          <?php foreach (LANGS as $code => $L): ?>
          <li><a href="<?= e(lang_url($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>" data-lang-set="<?= e($code) ?>"<?= $code === $LANG ? ' aria-current="true"' : '' ?>><?= flag($code) ?><span><?= e($L['name']) ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</header>
<main id="main">
