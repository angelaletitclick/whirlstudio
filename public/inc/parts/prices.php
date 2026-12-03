<?php /** Preise in Gruppen (2 Personen / bis zu 8 Personen, Kundenfeedback 24.11.2026). $book? = Ziel der Buttons */ $P = $C['prices']; $n = 0; ?>
<?php foreach ($P['groups'] as $g): ?>
<h3 class="prices__title"><?= e($g['title']) ?></h3>
<div class="prices">
<?php foreach ($g['cards'] as $p): $n++; ?>
  <div class="price">
    <p class="eyebrow"><?= e($p['tag']) ?></p>
    <p class="price__amount"><?= e(eur($p['amount'])) ?></p>
    <p class="price__label"><?= e($p['label']) ?></p>
    <p class="price__days"><?= e($p['days']) ?></p>
    <?= book_btn('Preiskarte ' . $n, $book ?? '/buchen#kalender') ?>
  </div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>
<p class="prices__note"><?= th('prices_note', [
    'note' => e($P['note']), 'capacity' => e($C['capacity']['label']),
    'wa' => wa_link('Preise WhatsApp', e(t('via_wa')), 'link-u'),
    'mail' => mail_link('Preise E-Mail', null, 'link-u'),
]) ?></p>
