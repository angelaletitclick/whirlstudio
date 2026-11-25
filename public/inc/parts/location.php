<?php /** Anfahrt mit statischem Kartenausschnitt (lokales Bild, kein externer Dienst; Kundenfeedback 24.11.2026) */
$a = $C['address']; ?>
<section class="sec sec--alt" id="anfahrt">
  <div class="wrap split">
    <div>
      <?php part('head', ['eyebrow' => 'Anfahrt', 'title' => $a['headline']]); ?>
      <div class="loc">
        <p class="loc__addr"><?= icon('pin') ?><span>WhirlStudio Hamburg<br><?= e($a['street']) ?><br><?= e($a['zip'] . ' ' . $a['city']) ?></span></p>
        <p class="muted"><?= e($a['nearby']) ?></p>
        <p class="muted"><strong>U-Bahn:</strong> <?= e($C['faq']['anreise']['a']) ?></p>
        <p class="muted"><strong>Parken:</strong> <?= e($C['faq']['parken']['a']) ?></p>
        <p><a class="btn btn--line" href="<?= e($a['maps']) ?>" target="_blank" rel="noopener">In Google Maps öffnen</a></p>
      </div>
    </div>
    <figure class="loc__map">
      <a href="<?= e($a['maps']) ?>" target="_blank" rel="noopener"><?= img($a['map'], $a['map_alt'], '(min-width: 900px) 50vw, 100vw') ?></a>
      <figcaption>Karte: <a href="<?= e($a['map_credit_url']) ?>" target="_blank" rel="noopener"><?= e($a['map_credit']) ?></a></figcaption>
    </figure>
  </div>
</section>
