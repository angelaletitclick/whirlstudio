<?php /** $r = Bewertungs-Array, $studio? = Name */ if (empty($r)) return; ?>
<a class="review<?= $r['source'] === 'Airbnb' ? ' review--airbnb' : '' ?>" href="<?= e($r['url']) ?>" target="_blank" rel="noopener">
  <span class="review__score"><?= e($r['score']) ?></span>
  <span class="review__txt">
    <span class="review__stars"><?= str_repeat(icon('star'), 5) ?></span>
    <span><?= th('review_meta', [
      'label' => '<strong>' . e($r['label']) . '</strong>', 'source' => e($r['source']), 'n' => (string) (int) $r['count'],
      'studio' => !empty($studio) ? ' · ' . e(t('studio')) . ' ' . e($studio) : '', 'date' => e($r['date']),
    ]) ?></span>
  </span>
</a>
