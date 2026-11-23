<?php /** Instagram-Reels über dem Footer (Nutzer 23.11.2026). Inhalte aus $C['reels'].
 *  Zwei-Klick: Instagram lädt erst nach „Alle akzeptieren“ oder Klick auf „Reels anzeigen“ (Logik in main.js). */
$r = $C['reels'];
if (!$r['items']) return; ?>
<section class="sec sec--alt reels" data-reels aria-labelledby="reels-t">
  <div class="wrap">
    <p class="eyebrow">Instagram</p>
    <h2 class="h2" id="reels-t"><?= hl($r['title']) ?></h2>
    <div class="reels__grid">
      <?php foreach ($r['items'] as $url): ?>
      <div class="reels__item" data-reel="<?= e($url) ?>">
        <a class="reels__ph" href="<?= e($url) ?>" target="_blank" rel="noopener"><?= icon('play') ?><span>Reel auf Instagram ansehen</span></a>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="reels__gate" data-reels-gate>
      <p>Die Reels werden von Instagram (Meta) bereitgestellt. Beim Anzeigen werden Daten wie eure IP-Adresse an Meta übertragen, auch in die USA. Mehr in der <a href="/datenschutz#instagram">Datenschutzerklärung</a>.</p>
      <p><button type="button" class="btn btn--line" data-reels-load>Reels anzeigen</button>
        <?php if ($r['profile']): ?><a class="btn btn--ghost" href="<?= e($r['profile']) ?>" target="_blank" rel="noopener">Zum Instagram-Profil</a><?php endif; ?></p>
    </div>
  </div>
</section>
