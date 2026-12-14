<?php /** Querverweise auf freigegebene Anlassseiten (SEO-Fahrplan 12/2026). $audience = 'paare' | 'gruppen'. Keine = nichts anzeigen. */
$links = landing_links($audience ?? null);
if (!$links) return; ?>
<section class="sec sec--tight">
  <div class="wrap center">
    <div>
      <p class="eyebrow"><?= e(t('more_ideas')) ?></p>
      <p class="btns btns--c">
        <?php foreach ($links as $lSlug => $lp): ?>
        <a class="btn btn--line" href="<?= e(url('/' . $lSlug)) ?>"><?= e($lp['nav']) ?></a>
        <?php endforeach; ?>
      </p>
    </div>
  </div>
</section>
