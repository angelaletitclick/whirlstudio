<?php /** Fotoreihe über die volle Breite. $items = [[bild, raum, studio?], ...]; studio leer = nur Raum in der Beschriftung */ ?>
<div class="strip" data-stamp="<?= e($C['times']['stamp'] . ' · WhirlStudio Hamburg') ?>">
  <?php foreach ($items as $it): [$im, $room] = $it; $st = $it[2] ?? ''; ?>
    <figure><?= img($im, $room . ($st !== '' ? ' im Studio ' . $st : ''), '(min-width: 640px) 25vw, 50vw') ?><figcaption class="slide__cap"><?= e($room) ?><?php if ($st !== ''): ?> <span>· <?= e($st) ?></span><?php endif; ?></figcaption></figure>
  <?php endforeach; ?>
</div>
