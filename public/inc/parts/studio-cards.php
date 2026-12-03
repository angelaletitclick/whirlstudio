<?php /** $exclude? = Slug, der nicht gezeigt wird (Querverweis auf Studio-Seite) */ ?>
<div class="cards<?= !empty($exclude) ? ' cards--one' : '' ?>">
<?php foreach ($C['studios'] as $s): if (!empty($exclude) && $s['slug'] === $exclude) continue; ?>
  <a class="card" href="<?= e(url('/' . $s['slug'])) ?>">
    <div class="card__img"><?= !empty($exclude) ? img($s['hero'], t('studio') . ' ' . $s['name'], '100vw') : img($s['card'], t('studio') . ' ' . $s['name'], '(min-width: 760px) 50vw, 100vw') ?></div>
    <div class="card__body<?= !empty($exclude) ? ' wrap' : '' ?>">
      <p class="eyebrow"><?= e(!empty($exclude) ? t('or_rather') : t('studio')) ?></p>
      <h3 class="card__t"><?= e($s['name']) ?></h3>
      <p class="card__tag"><?= e($s['tagline']) ?></p>
      <span class="link"><?= e(t('view_studio')) ?> <?= icon('arrow') ?></span>
    </div>
  </a>
<?php endforeach; ?>
</div>
