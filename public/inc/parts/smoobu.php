<?php /** $url = Smoobu-Iframe-URL (nur fürs Skript), $id = Container-ID */
$sm = $C['smoobu'];
$page = $sm['page']; // Buchungsseite für Links in neuem Tab – die Iframe-URL liefert nur JSON ?>
<div class="booking" id="kalender">
  <?php /* Übersicht direkt am Kalender: Preis, Zeiten, Storno, Kontakt (alles aus content.php) */ ?>
  <div class="booking__info">
    <p><span class="eyebrow"><?= e(t('cal_price')) ?></span><strong><?= e(t('from_night', ['price' => eur($C['prices']['from'])])) ?></strong><?= e(t('cal_price_note')) ?></p>
    <p><span class="eyebrow"><?= e(t('cal_times')) ?></span><strong><?= e(t('checkin', ['time' => $C['times']['checkin']])) ?></strong><?= e(t('checkout', ['time' => $C['times']['checkout']])) ?></p>
    <p><span class="eyebrow"><?= e(t('cal_after')) ?></span><strong><?= e(t('cal_confirm')) ?></strong><?= e(t('cal_storno')) ?></p>
    <p><span class="eyebrow"><?= e(t('cal_questions')) ?></span><strong><?= mail_link('Kalender E-Mail', e(t('cal_write'))) ?></strong><?= e($C['capacity']['extra_note']) ?></p>
  </div>
  <div class="booking__frame" data-smoobu
       data-script="<?= e($sm['script']) ?>" data-base="<?= e($sm['base']) ?>"
       data-url="<?= e($url) ?>" data-target="<?= e($id) ?>">
    <div id="<?= e($id) ?>" class="booking__iframe"></div>
    <div class="booking__loading" hidden data-smoobu-loading><?= e(t('cal_loading')) ?></div>
    <div class="booking__fallback" hidden data-smoobu-fallback>
      <p><?= e(t('cal_fail')) ?></p>
      <?= book_btn('Smoobu Fallback', $page, '', ['target' => '_blank', 'rel' => 'noopener']) ?>
    </div>
  </div>
</div>
