<?php $a = $C['address']; ?>
<section class="sec sec--alt" id="anfahrt">
  <div class="wrap split">
    <?php part('head', ['eyebrow' => t('loc_eyebrow'), 'title' => t('loc_title', ['district' => $a['district']])]); ?>
    <div class="loc">
      <p class="loc__addr"><?= icon('pin') ?><span>WhirlStudio Hamburg<br><?= e($a['street']) ?><br><?= e($a['zip'] . ' ' . $a['city']) ?></span></p>
      <p class="muted"><?= e(t('loc_note', ['note' => $a['note']])) ?></p>
      <?php /* TODO: Parken & ÖPNV vom Kunden */ ?>
      <p><a class="btn btn--line" href="<?= e($a['maps']) ?>" target="_blank" rel="noopener"><?= e(t('maps')) ?></a></p>
    </div>
  </div>
</section>
