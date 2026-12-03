<?php /** Vollbild-Slider. $items = [[bild, alt, raum], ...], $studio? = Name für die Beschriftung */ global $IMG;
$items = array_values(array_filter($items, fn($it) => isset($IMG[$it[0]])));
$n = count($items);
?>
<div class="slider" data-slider data-gallery aria-roledescription="<?= e(t('carousel')) ?>" aria-label="<?= e(t('images')) ?><?= !empty($studio) ? ' ' . e(t('studio')) . ' ' . e($studio) : '' ?>">
  <div class="slider__track" data-slider-track tabindex="0">
  <?php foreach ($items as $i => [$name, $alt, $room]): $set = $IMG[$name]; $big = $set[count($set) - 1]; ?>
    <figure class="slide" aria-roledescription="<?= e(t('image')) ?>" aria-label="<?= e(t('img_of', ['i' => $i + 1, 'n' => $n, 'room' => room($room)])) ?>">
      <a href="/img/<?= e($big[2]) ?>" data-lb data-caption="<?= e(room($room)) ?>"<?php if (credit($name) !== ''): ?> data-credit="<?= e(credit($name)) ?>" data-credit-url="<?= e(credit_url($name)) ?>"<?php endif; ?> aria-label="<?= e(t('enlarge', ['alt' => $alt])) ?>">
        <?= img($name, $alt, '100vw', ['lazy' => $i > 0]) ?>
      </a>
      <figcaption class="slide__cap"><?= e(room($room)) ?><?php if (!empty($studio)): ?> <span>· <?= e($studio) ?></span><?php endif; ?><?php if (credit($name) !== ''): ?> <span>· <?= credit_link($name) ?></span><?php endif; ?></figcaption>
    </figure>
  <?php endforeach; ?>
  </div>
  <div class="slider__ui">
    <button type="button" class="slider__btn" data-slider-prev aria-label="<?= e(t('img_prev')) ?>"><?= icon('prev') ?></button>
    <span class="slider__count" aria-live="polite"><span data-slider-cur>1</span> / <?= $n ?></span>
    <button type="button" class="slider__btn" data-slider-next aria-label="<?= e(t('img_next')) ?>"><?= icon('next') ?></button>
  </div>
</div>
