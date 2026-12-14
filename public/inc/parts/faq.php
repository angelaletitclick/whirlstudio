<?php /** FAQ als Akkordeon.
 *  $keys?   = Auswahl an FAQ-Schlüsseln aus $C['faq'] (leer = alle)
 *  $groups? = [ui-Schlüssel der Überschrift => [Schlüssel, ...]] (Startseite, Nutzer 25.11.2026: Gruppen nebeneinander)
 *  $extra?  = zusätzliche Fragen dieser Seite [['q' => …, 'a' => …], …] (z. B. aus $C['landings'][…]['faq_extra'])
 *  $schema? = false: keine FAQPage-Auszeichnung ausgeben (Seiten mit mehreren FAQ-Blöcken geben sie einmal gesammelt aus, siehe faq_schema())
 *  Fragen sind Überschriften (SEO-Fahrplan 12/2026): h3, in Gruppen h4 unter der Gruppen-Überschrift h3. */
$grouped = !empty($groups);
$groups = $groups ?? ['' => $keys ?? array_keys($C['faq'])];
$qtag = $grouped ? 'h4' : 'h3';
$all = [];
?>
<div class="faq<?= $grouped ? ' faq--groups' : '' ?>">
<?php foreach ($groups as $title => $ks):
    $items = array_values(array_filter(array_map(fn($k) => $C['faq'][$k] ?? null, $ks)));
    if ($title === '' && !empty($extra)) $items = array_merge($items, $extra);
    array_push($all, ...$items); ?>
  <div class="faq__col">
  <?php if ($title !== ''): ?><h3 class="faq__group eyebrow"><?= e(t($title)) ?></h3><?php endif; ?>
  <?php foreach ($items as $f): ?>
  <details class="faq__item">
    <?php /* HTML erlaubt genau eine Überschrift in <summary>. */ ?>
    <summary><<?= $qtag ?> class="faq__q"><?= e($f['q']) ?></<?= $qtag ?>><?= icon('plus') ?></summary>
    <div class="faq__a"><p><?= e($f['a']) ?></p></div>
  </details>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
</div>
<?php if ($schema ?? true) echo faq_schema($all); ?>
