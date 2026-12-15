<?php
require __DIR__ . '/inc/bootstrap.php';

$slug = $_GET['s'] ?? '';
if (!is_string($slug) || !isset($C['studios'][$slug])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$s = $C['studios'][$slug];
$other = $slug === 'pretty' ? 'vibe' : 'pretty';
$smoobuUrl = $C['smoobu'][$slug] ?? $C['smoobu']['all'];

page_start([
    'title' => t('studio_title', ['name' => $s['name']]),
    'description' => t('studio_desc', ['name' => $s['name'], 'tagline' => $s['tagline'], 'size' => $s['size'], 'price' => eur($C['prices']['from'])]),
    'path' => '/' . $slug,
    'view' => 'Studio ' . $s['name'],
    'crumb' => t('studio') . ' ' . $s['name'],
    'about' => SITE_URL . '/' . $slug . '#apartment',
    'og' => $IMG[$s['hero']][1][2],
]);
?>

<section class="hero hero--studio">
  <div class="hero__bg"><?= img($s['hero'], t('studio_alt', ['name' => $s['name']]), '100vw', ['eager' => true, 'mobile' => $s['hero_m']]) ?></div>
  <div class="wrap hero__in">
    <p class="eyebrow"><?= e(t('studio')) ?> · <?= hl($C['claim']) ?></p>
    <?php /* H1 = Name + Suchbegriff (SEO-Fahrplan 12/2026). Der Name allein (.h1) wird im Hero animiert. */ ?>
    <h1 class="hero__h1"><span class="h1 h1--name"><?= e($s['name']) ?></span> <span class="h1__sub"><?= hl(t('studio_h1')) ?></span></h1>
    <?= hero_lead($s['tagline']) ?>
    <div class="btns">
      <?= book_btn('Studio Hero ' . $s['name'], '#kalender') ?>
    </div>
    <ul class="hero__facts">
      <li><?= e(t('from_night', ['price' => eur($C['prices']['from'])])) ?></li>
      <li><?= e($s['size']) ?></li>
      <li><?= e($C['capacity']['label']) ?></li>
      <li><?= e($s['pool']) ?></li>
      <li><?= e(t('checkin', ['time' => $C['times']['checkin']])) ?></li>
    </ul>
  </div>
</section>

<?php /* Fotoreihe zuerst, dann Ausstattung (Nutzer 03.12.2026) */ ?>
<?php $GLOBALS['switch_groups'][] = 'galerie'; $gv = $GLOBALS['variant']['galerie']; ?>
<?php if ($gv !== 'o'): /* Test: Galerie-Varianten, siehe inc/parts/gallery-alt.php */ ?>
<section class="sec gal-sec" id="bilder" aria-label="<?= e(t('images')) ?>">
  <?php part('gallery-alt', ['items' => $s['gallery'], 'studio' => $s['name'], 'variant' => $gv]); ?>
</section>
<?php else: ?>
<section class="slider-sec" id="bilder" aria-label="<?= e(t('images')) ?>">
  <?php part('gallery', ['items' => $s['gallery'], 'studio' => $s['name']]); ?>
</section>
<?php endif; ?>

<section class="sec">
  <div class="wrap">
    <div class="split">
      <div>
        <?php part('head', ['title' => t('features_title'), 'text' => t('features_text')]); ?>
        <?php part('review', ['r' => $s['review']]); ?>
      </div>
      <?php part('features', ['items' => array_merge($s['features'], $C['features_all'])]); ?>
    </div>
    <?php part('perks'); ?>
  </div>
</section>

<section class="sec sec--alt">
  <div class="wrap">
    <?php part('head', ['title' => t('free_dates'), 'text' => t('book_studio', ['name' => $s['name']]), 'center' => true]); ?>
    <?php part('smoobu', ['url' => $smoobuUrl, 'id' => 'apartmentIframe' . ucfirst($slug)]); ?>
  </div>
</section>

<section class="sec sec--sun">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'center' => true]); ?>
    <?php part('prices', ['book' => '#kalender']); ?>
  </div>
</section>

<?php part('guest-reviews', ['only' => $C_DE['studios'][$slug]['name']]); ?>

<section class="sec">
  <div class="wrap split">
    <?php part('head', ['title' => t('faq'), 'text' => t('faq_short')]); ?>
    <?php part('faq', ['keys' => ['personen', 'inklusive', 'ankunft', 'anfahrt', 'mitbringen', 'party', 'storno']]); ?>
  </div>
</section>

<section class="other" aria-label="<?= e(t('other_studio')) ?>">
  <?php part('studio-cards', ['exclude' => $slug]); ?>
</section>

<?php part('closing', ['image' => $s['gallery'][0][0] ?? 'pool-herz' /* = bisheriges Abschlussbild (Reihenfolge 03.12.2026 gedreht) */, 'alt' => $s['gallery'][0][1] ?? '', 'book' => '#kalender', 'eyebrow' => t('studio') . ' ' . $s['name'], 'title' => $C['occasions']['default']['title']]); ?>

<?php page_end(['path' => '/' . $slug, 'trust' => $slug]); ?>
