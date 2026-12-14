<?php
/** Zielgruppen-Seite: bedient /paare und /gruppen (siehe .htaccess und tools/router.php) */
require __DIR__ . '/inc/bootstrap.php';

$slug = $_GET['z'] ?? '';
if (!is_string($slug) || !isset($C['audiences'][$slug])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$au = $C['audiences'][$slug];
$auDe = $C_DE['audiences'][$slug]; // für Tracking-Labels (bleiben deutsch, egal welche Sprache)
$bookHref = '/buchen?anlass=' . $au['landing'] . '#kalender';

// "Warum WhirlStudio": die Liste 'auszeit' aus content.php, die Punkte der Zielgruppe ('first') vorn und groß.
// Sortiert wird über die deutschen Titel, damit es in jeder Sprache gleich ist.
$deItems = $C_DE['auszeit']['items'];
$rank = fn(int $k) => ($i = array_search($deItems[$k]['title'], $auDe['first'], true)) === false ? 99 + $k : $i;
$keys = array_keys($C['auszeit']['items']);
usort($keys, fn($x, $y) => $rank($x) <=> $rank($y));
$items = array_map(fn($k) => $C['auszeit']['items'][$k], $keys);

page_start([
    'title' => $au['title'] . ' | WhirlStudio Hamburg',
    'description' => t('aud_desc', ['lead' => $au['lead'], 'price' => eur($C['prices']['from']), 'checkin' => $C['times']['checkin']]),
    'path' => '/' . $slug,
    'view' => $auDe['eyebrow'],
    'crumb' => $au['nav'],
    'og' => $IMG[$au['hero']][1][2],
]);
?>

<section class="hero hero--studio hero--<?= e($au['slug']) ?>">
  <div class="hero__bg"><?= img($au['hero'], $au['hero_alt'] ?? $au['image_alt'], '100vw', ['eager' => true, 'mobile' => $au['hero_m']]) ?></div>
  <div class="wrap hero__in">
    <p class="eyebrow"><?= e($au['eyebrow']) ?> · <?= hl($C['claim']) ?></p>
    <h1 class="h1"><?= hl($au['title']) ?></h1>
    <?= hero_lead($au['hero_lead'] ?? $au['lead'], $au['hero_lead_short'] ?? null) ?>
    <div class="btns">
      <?= book_btn('Zielgruppe Hero ' . $auDe['eyebrow'], $bookHref) ?>
      <a class="btn btn--ghost" href="#studios"><?= e(t('see_studios')) ?></a>
    </div>
    <ul class="hero__facts">
      <li><?= e(t('from_night', ['price' => eur($C['prices']['from'])])) ?></li>
      <li><?= e(t('from_night_group', ['price' => eur($C['prices']['from_group']), 'max' => $C['capacity']['max']])) ?></li>
      <?php foreach ($C['hero_facts'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="sec" id="warum">
  <div class="wrap">
    <?php part('why', [
        'title' => t('why_title'), 'occasions' => $au['occasions'], 'occasion_links' => occasion_links($slug), 'items' => $items,
        'image' => $au['why_image'] ?? $au['image'], 'image_alt' => $au['why_image_alt'] ?? $au['image_alt'],
    ]); ?>
  </div>
</section>

<?php /* Fotoreihe je Zielgruppe (Nutzer 23.11.2026), Bilder in content.php audiences[...]['strip'] */ ?>
<?php if (!empty($au['strip'])) part('strip', ['items' => $au['strip']]); ?>

<?php part('landing-links', ['audience' => $slug]); /* erscheint, sobald passende Anlassseiten live sind */ ?>

<section class="sec sec--dark" id="studios">
  <div class="wrap">
    <?php part('head', ['title' => $C['studios_intro']['title'], 'text' => $C['studios_intro']['text'], 'center' => true]); ?>
    <?php part('studio-cards'); ?>
    <div class="center"><?php part('review', ['r' => $C['studios']['pretty']['review'], 'studio' => 'PRETTY']); ?></div>
  </div>
</section>

<section class="sec sec--sun">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'center' => true]); ?>
    <?php part('prices', ['book' => $bookHref]); ?>
  </div>
</section>

<section class="sec">
  <div class="wrap split">
    <?php part('head', ['title' => t('faq'), 'text' => t('faq_short')]); ?>
    <?php part('faq', ['keys' => $au['faq']]); ?>
  </div>
</section>

<?php $occ = $C['occasions'][$au['landing']] ?? $C['occasions']['default']; ?>
<?php part('closing', ['image' => $au['image'], 'alt' => $au['image_alt'], 'book' => $bookHref, 'eyebrow' => $au['eyebrow'], 'title' => $occ['title']]); ?>

<?php page_end(); ?>
