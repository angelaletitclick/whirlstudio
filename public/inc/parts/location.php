<?php /** Anfahrt mit statischem Kartenausschnitt (lokales Bild, kein externer Dienst; Kundenfeedback 24.11.2026) */
$a = $C['address']; ?>
<section class="sec sec--alt" id="anfahrt">
  <div class="wrap split">
    <div>
      <?php part('head', ['title' => t('loc_eyebrow')]); /* Überschrift „Mitten in Hamburg – in Alsternähe“ entfernt (Nutzer 25.11.2026) */ ?>
      <div class="loc">
        <p class="loc__addr"><?= icon('pin') ?><span>WhirlStudio Hamburg<br><?= e($a['street']) ?><br><?= e($a['zip'] . ' ' . $a['city']) ?></span></p>
        <p class="muted"><?= e($a['nearby']) ?></p>
        <p class="muted"><strong><?= e(t('loc_transit')) ?>:</strong> <?= e($a['transit']) ?></p>
        <p class="muted"><strong><?= e(t('loc_parking')) ?>:</strong> <?= e($a['parking']) ?></p>
        <p><a class="btn btn--line" href="<?= e($a['maps']) ?>" target="_blank" rel="noopener"><?= e(t('maps')) ?></a></p>
      </div>
    </div>
    <figure class="loc__map">
      <a href="<?= e($a['maps']) ?>" target="_blank" rel="noopener"><?= img($a['map'], $a['map_alt'], '(min-width: 900px) 50vw, 100vw') ?></a>
      <figcaption><?= e(t('map_label')) ?>: <a href="<?= e($a['map_credit_url']) ?>" target="_blank" rel="noopener"><?= e($a['map_credit']) ?></a></figcaption>
    </figure>
  </div>
</section>
