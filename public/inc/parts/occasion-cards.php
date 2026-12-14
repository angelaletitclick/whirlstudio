<?php /** „Eure Anlässe“ (Startseite, Nutzer 14.12.2026: ausprobieren): Bildkarten zu allen freigegebenen Anlassseiten
 *  der aktuellen Sprache. Ist keine live, erscheint der Abschnitt nicht. Bild = Titelbild der Anlassseite. */
$links = landing_links();
if (!$links) return; ?>
<section class="sec" id="anlaesse">
  <div class="wrap">
    <?php part('head', ['title' => t('occ_title'), 'text' => t('occ_text'), 'center' => true]); ?>
    <div class="cards cards--occ">
    <?php foreach ($links as $lSlug => $lp): ?>
      <a class="card" href="<?= e(url('/' . $lSlug)) ?>">
        <div class="card__img"><?= img($lp['hero'], $lp['hero_alt'], '(min-width: 900px) 33vw, (min-width: 760px) 50vw, 100vw') ?></div>
        <div class="card__body">
          <h3 class="card__t"><?= e($lp['nav']) ?></h3>
          <?php if (!empty($lp['lead_short'])): ?><p class="card__tag"><?= e($lp['lead_short']) ?></p><?php endif; ?>
          <span class="link"><?= e(t('occ_more')) ?> <?= icon('arrow') ?></span>
        </div>
      </a>
    <?php endforeach; ?>
    </div>
  </div>
</section>
