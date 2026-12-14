<?php
/** Landingpage für Social-Media-Ads, mit Hauptmenü. Überschrift je Anzeige: /buchen?anlass=geburtstag */
require __DIR__ . '/inc/bootstrap.php';

$key = $_GET['anlass'] ?? 'default';
$occ = (is_string($key) && isset($C['occasions'][$key])) ? $C['occasions'][$key] : $C['occasions']['default'];
$P = $C['prices'];

page_start([
    'title' => t('book_title', ['title' => $occ['title']]),
    'description' => t('book_desc', ['price' => eur($P['cards'][0]['amount'])]),
    'path' => '/buchen',
    'landing' => true,
    'solid' => true,
    'view' => 'Buchungsseite',
    'crumb' => $C['book_label'],
]);
?>

<section class="sec sec--alt book-top">
  <div class="wrap">
    <header class="shead shead--c">
      <p class="eyebrow"><?= e(t('free_dates')) ?> · <?= hl($C['claim']) ?></p>
      <h1 class="h2"><?= hl($occ['title']) ?></h1>
      <p class="lead"><?= e($occ['lead']) ?></p>
    </header>
    <?php part('smoobu', ['url' => $C['smoobu']['all'], 'id' => 'apartmentIframeAll']); ?>
  </div>
</section>

<section class="sec sec--tight">
  <div class="wrap">
    <ul class="usp">
      <li><strong><?= e(t('usp1_t')) ?></strong><span><?= e(t('usp1')) ?></span></li>
      <li><strong><?= e(t('usp2_t')) ?></strong><span><?= e(t('usp2', ['capacity' => $C['capacity']['label']])) ?></span></li>
      <li><strong><?= e(t('usp3_t')) ?></strong><span><?= e($C['address']['street']) ?>, <?= e($C['address']['district']) ?></span></li>
    </ul>
  </div>
</section>

<section class="sec sec--sun">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'center' => true]); ?>
    <?php part('prices', ['book' => '#kalender']); ?>
  </div>
</section>

<section class="sec sec--tight">
  <div class="wrap">
    <div class="pick">
      <?php foreach ($C['studios'] as $s): ?>
        <figure class="pick__i">
          <?= img($s['card'], t('studio') . ' ' . $s['name'], '(min-width: 900px) 50vw, 100vw') ?>
          <figcaption><strong><?= e($s['name']) ?></strong> <?= e($s['tagline']) ?></figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
    <div class="center"><?php part('review', ['r' => $C['studios']['pretty']['review'], 'studio' => 'PRETTY']); ?></div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <?php part('head', ['title' => t('next_title'), 'text' => t('next_text')]); ?>
    <?php part('steps'); ?>
  </div>
</section>

<section class="sec sec--lilac">
  <div class="wrap split">
    <?php part('head', ['title' => t('faq'), 'text' => t('faq_short')]); ?>
    <?php part('faq', ['keys' => ['personen', 'zahlung', 'ankunft', 'fruehstueck', 'storno']]); ?>
  </div>
</section>

<?php page_end(['landing' => true]); ?>
