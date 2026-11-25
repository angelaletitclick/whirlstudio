<?php /** FAQ als Akkordeon. $keys? = Auswahl an FAQ-Schlüsseln, $groups? = ['Überschrift' => [Schlüssel, ...]] (Startseite, Nutzer 25.11.2026) */
$groups = $groups ?? [null => $keys ?? array_keys($C['faq'])];
$all = [];
?>
<div class="faq">
<?php foreach ($groups as $title => $ks): ?>
  <?php if ($title): ?><p class="faq__group eyebrow"><?= e($title) ?></p><?php endif; ?>
  <?php foreach ($ks as $k): if (!isset($C['faq'][$k])) continue; $f = $all[] = $C['faq'][$k]; ?>
  <details class="faq__item">
    <summary><span><?= e($f['q']) ?></span><?= icon('plus') ?></summary>
    <div class="faq__a"><p><?= e($f['a']) ?></p></div>
  </details>
  <?php endforeach; ?>
<?php endforeach; ?>
</div>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $all),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
