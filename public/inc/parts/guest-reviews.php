<?php /** Gästebewertungen (Nutzer 03.12.2026). Inhalte aus $C['guest_reviews'], nur echte Bewertungen. Leer = nichts anzeigen. */
// $only = Studioname (z. B. 'PRETTY'): auf der Studioseite nur dessen Bewertungen (Nutzer 03.12.2026)
$items = $C['guest_reviews'] ?? [];
if (!empty($only)) $items = array_values(array_filter($items, fn($r) => ($r['studio'] ?? '') === $only));
if (!$items) return; ?>
<section class="sec sec--alt greviews" aria-labelledby="greviews-t">
  <div class="wrap">
    <header class="shead shead--c">
      <p class="eyebrow"><?= e(t('reviews_eyebrow')) ?></p>
      <h2 class="h2" id="greviews-t"><?= hl(t('reviews_title')) ?></h2>
    </header>
    <?php $slider = !empty($slider) && count($items) > 1; /* $slider: Startseite als Slider (Nutzer 03.12.2026) */ ?>
    <?php if ($slider): ?><div class="rslider" data-rslider><?php endif; ?>
    <ul class="greviews__list<?= $slider ? ' greviews__list--slider' : '' ?>"<?= $slider ? ' data-rslider-track tabindex="0"' : '' ?>>
      <?php foreach ($items as $r): ?>
      <li class="greview">
        <blockquote><p>„<?= e($r['text']) ?>“</p></blockquote>
        <?php if (!empty($r['translated'])): ?><p class="greview__tr"><?= e(t('translated')) ?></p><?php endif; ?>
        <p class="greview__by"><strong><?= e($r['name']) ?></strong>
          <span><?php $meta = array_filter([$r['source'] ?? '', !empty($r['studio']) && empty($only) ? t('studio') . ' ' . $r['studio'] : '', $r['date'] ?? '']); ?>
          <?php if (!empty($r['url'])): ?><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e(implode(' · ', $meta)) ?></a><?php else: ?><?= e(implode(' · ', $meta)) ?><?php endif; ?></span></p>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php if ($slider): ?>
      <div class="rslider__ui">
        <button type="button" class="slider__btn" data-rslider-prev aria-label="<?= e(t('reviews_prev')) ?>"><?= icon('prev') ?></button>
        <button type="button" class="slider__btn" data-rslider-next aria-label="<?= e(t('reviews_next')) ?>"><?= icon('next') ?></button>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
