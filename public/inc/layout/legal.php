<?php
/** Rahmen für Rechtsseiten: $title, $path, $body (Datei oder HTML).
 *  Rechtstexte gibt es nur auf Deutsch; in anderen Sprachen steht ein Hinweis darüber ($de_only, Standard: ja). */
page_start(['title' => $title . ' – WhirlStudio Hamburg', 'description' => t('legal_desc', ['title' => $title]), 'path' => $path, 'solid' => true, 'noindex' => $path === '/404', 'nolang' => $path === '/404',
    'crumb' => $path === '/404' ? null : $title, 'noschema' => $path === '/404']);
?>
<section class="sec legal">
  <div class="wrap wrap--narrow">
    <h1 class="h2"><?= e($title) ?></h1>
    <?php if ($LANG !== 'de' && ($de_only ?? true)): ?><p class="legal__note"><?= e(t('legal_de_only')) ?></p><?php endif; ?>
    <div lang="<?= ($de_only ?? true) ? 'de' : e($LANG) ?>"><?= $body ?></div>
  </div>
</section>
<?php page_end(['legal' => true]); ?>
