<?php /** $keys? = Auswahl an FAQ-Schlüsseln aus $C['faq'] (leer = alle)
 *  $extra? = zusätzliche Fragen dieser Seite [['q' => …, 'a' => …], …] (z. B. aus $C['landings'][…]['faq_extra'])
 *  $tag? = Überschriftenebene der Fragen (Standard h3; Startseite h4 unter den Themen-Überschriften)
 *  $schema? = false: keine FAQPage-Auszeichnung ausgeben (Seiten mit mehreren FAQ-Blöcken geben sie einmal gesammelt aus, siehe faq_schema()) */
$items = !empty($keys) ? array_filter(array_map(fn($k) => $C['faq'][$k] ?? null, $keys)) : $C['faq'];
if (!empty($extra)) $items = array_merge(array_values($items), $extra);
?>
<div class="faq">
<?php foreach ($items as $f): ?>
  <details class="faq__item">
    <?php /* Frage als h3 (SEO-Fahrplan 12/2026). HTML erlaubt genau eine Überschrift in <summary>. */ ?>
    <?php $tg = in_array($tag ?? 'h3', ['h3', 'h4'], true) ? ($tag ?? 'h3') : 'h3'; ?>
    <summary><<?= $tg ?> class="faq__q"><?= e($f['q']) ?></<?= $tg ?>><?= icon('plus') ?></summary>
    <div class="faq__a"><p><?= e($f['a']) ?></p></div>
  </details>
<?php endforeach; ?>
</div>
<?php if ($schema ?? true) echo faq_schema($items); ?>
