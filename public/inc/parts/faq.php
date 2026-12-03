<?php /** FAQ als Akkordeon. $keys? = Auswahl an FAQ-Schlüsseln, $groups? = [ui-Schlüssel der Überschrift => [Schlüssel, ...]] (Startseite, Nutzer 25.11.2026: Gruppen nebeneinander) */
$grouped = !empty($groups);
$groups = $groups ?? ['' => $keys ?? array_keys($C['faq'])];
$all = [];
?>
<div class="faq<?= $grouped ? ' faq--groups' : '' ?>">
<?php foreach ($groups as $title => $ks): ?>
  <div class="faq__col">
  <?php if ($title !== ''): ?><p class="faq__group eyebrow"><?= e(t($title)) ?></p><?php endif; ?>
  <?php foreach ($ks as $k): if (!isset($C['faq'][$k])) continue; $f = $all[] = $C['faq'][$k]; ?>
  <details class="faq__item">
    <summary><span><?= e($f['q']) ?></span><?= icon('plus') ?></summary>
    <div class="faq__a"><p><?= e($f['a']) ?></p></div>
  </details>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
</div>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $all),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
