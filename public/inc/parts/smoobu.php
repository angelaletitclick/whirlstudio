<?php /** $url = Smoobu-Iframe-URL (nur fürs Skript), $id = Container-ID */
$sm = $C['smoobu'];
$page = $sm['page']; // Buchungsseite für Links in neuem Tab – die Iframe-URL liefert nur JSON ?>
<div class="booking" id="kalender">
  <?php /* Übersicht direkt am Kalender: Preis, Zeiten, Storno, Kontakt (alles aus content.php) */ ?>
  <div class="booking__info">
    <p><span class="eyebrow">Preis</span><strong>ab <?= e(eur($C['prices']['from'])) ?> pro Nacht für 2</strong>inkl. MwSt. &amp; Touristensteuer</p>
    <p><span class="eyebrow">Ankunft &amp; Abreise</span><strong>Check-in <?= e($C['times']['checkin']) ?></strong>Check-out <?= e($C['times']['checkout']) ?></p>
    <p><span class="eyebrow">Nach der Buchung</span><strong>Bestätigung in 24 Std.</strong>Nicht kostenfrei stornierbar</p>
    <p><span class="eyebrow">Fragen?</span><strong><?= tel_link('Kalender Telefon') ?></strong><?= e($C['capacity']['extra_note']) ?></p>
  </div>
  <div class="booking__frame" data-smoobu
       data-script="<?= e($sm['script']) ?>" data-base="<?= e($sm['base']) ?>"
       data-url="<?= e($url) ?>" data-target="<?= e($id) ?>">
    <div id="<?= e($id) ?>" class="booking__iframe"></div>
    <div class="booking__loading" hidden data-smoobu-loading>Kalender wird geladen …</div>
    <?php /* Zwei-Klick-Lösung: Smoobu lädt erst nach Einwilligung (Cookie-Banner) oder nach Klick hier (Nutzer 23.11.2026) */ ?>
    <div class="booking__fallback" hidden data-smoobu-gate>
      <p>Der Buchungskalender wird von Smoobu bereitgestellt. Beim Anzeigen wird eure IP-Adresse an Smoobu übertragen. Mehr in der <a href="/datenschutz#smoobu">Datenschutzerklärung</a>.</p>
      <p><button type="button" class="btn btn--line" data-smoobu-load>Buchungskalender anzeigen</button></p>
      <p>oder <?= book_btn('Smoobu Gate', $page, '', ['target' => '_blank', 'rel' => 'noopener']) ?></p>
    </div>
    <div class="booking__fallback" hidden data-smoobu-fallback>
      <p>Der Buchungskalender konnte nicht geladen werden – vielleicht blockiert ein Werbeblocker ihn.</p>
      <?= book_btn('Smoobu Fallback', $page, '', ['target' => '_blank', 'rel' => 'noopener']) ?>
    </div>
  </div>
</div>
