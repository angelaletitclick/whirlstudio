<?php /** Zielgruppen-Abschnitte (Startseite): Pärchen + Mädelsabend/Gruppen */ ?>
<?php $k = 0; foreach ($C['audiences'] as $au): ?>
<section class="sec aud aud--<?= e($au['slug']) ?>" id="<?= e($au['slug']) ?>">
  <div class="wrap aud__grid<?= $k++ % 2 ? ' aud__grid--rev' : '' ?>">
    <div class="aud__media"><?= img($au['image'], $au['image_alt'], '(min-width: 900px) 50vw, 100vw') ?></div>
    <div class="aud__text">
      <p class="eyebrow"><?= e($au['eyebrow']) ?></p>
      <h2 class="h2"><?= hl($au['title']) ?></h2>
      <p><?= e($au['lead']) ?></p>
      <ul class="chips" aria-label="<?= e(t('occasions_aria')) ?>">
        <?php $occLinks = occasion_links($au['slug']); foreach ($au['occasions'] as $i => $o): ?><li><?php if (!empty($occLinks[$i])): ?><a href="<?= e($occLinks[$i]) ?>"><?= e($o) ?> <span aria-hidden="true">→</span></a><?php else: ?><?= e($o) ?><?php endif; ?></li><?php endforeach; ?>
      </ul>
      <div class="btns">
        <a class="btn btn--line" href="<?= e(url('/' . $au['slug'])) ?>"><?= e(t('more')) ?></a>
        <?= book_btn('Zielgruppe ' . $C_DE['audiences'][$au['slug']]['eyebrow'], '/buchen?anlass=' . $au['landing'] . '#kalender') ?>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>
