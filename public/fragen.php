<?php
/** /fragen: alle Gästefragen nach Themen (SEO-Fahrplan 12/2026, Schritt 13). Fragen und Gruppen in content.php ('faq', 'faq_groups'). */
require __DIR__ . '/inc/bootstrap.php';

$groups = array_map(fn($g) => [t($g[0]), $g[1]], $C['faq_groups']);

page_start([
    'title' => t('faq_page_title'),
    'description' => t('faq_page_desc'),
    'path' => '/fragen',
    'solid' => true,
    'view' => 'Fragen',
    'crumb' => t('faq'),
]);
?>

<section class="sec sec--alt book-top">
  <div class="wrap">
    <header class="shead shead--c">
      <p class="eyebrow"><?= e(t('faq')) ?> · <?= hl($C['claim']) ?></p>
      <h1 class="h2"><?= hl(t('faq_page_h1')) ?></h1>
      <p class="lead"><?= e(t('faq_page_lead')) ?></p>
    </header>
  </div>
</section>

<?php foreach ($groups as $i => [$title, $keys]): ?>
<section class="sec<?= $i % 2 ? ' sec--alt' : '' ?>">
  <div class="wrap split">
    <?php part('head', ['title' => $title]); ?>
    <?php part('faq', ['keys' => $keys, 'schema' => false]); ?>
  </div>
</section>
<?php endforeach; ?>

<section class="sec sec--sun">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'center' => true]); ?>
    <?php part('prices'); ?>
    <p class="center muted"><?= e(t('faq_ask')) ?>&nbsp;<?= mail_link('Fragen-Seite E-Mail', null, 'link-u') ?></p>
  </div>
</section>

<?php part('closing'); ?>

<?php /* Eine FAQPage-Auszeichnung für alle Fragen der Seite */
echo faq_schema(array_merge(...array_map(fn($g) => array_values(array_filter(array_map(fn($k) => $C['faq'][$k] ?? null, $g[1]))), $groups))); ?>

<?php page_end(); ?>
