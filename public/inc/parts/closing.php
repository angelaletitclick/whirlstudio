<?php /** $image?, $alt?, $book?, $eyebrow?, $title? (Standard: $C['closing'], Startseite)
 *  $alt: Alt-Text des Hintergrundbilds (SEO-Fahrplan 12/2026: keine Inhaltsbilder ohne Alt-Text). */ ?>
<section class="closing">
  <div class="closing__bg"><?= img($image ?? 'pool-herz', $alt ?? (isset($image) ? '' : t('alt_closing')), '100vw') ?></div>
  <div class="wrap closing__in">
    <p class="eyebrow"><?= e($eyebrow ?? $C['closing']['eyebrow']) ?></p>
    <h2 class="h2"><?= hl($title ?? $C['closing']['title']) ?></h2>
    <div class="btns btns--c">
      <?= book_btn('Abschluss', $book ?? '/buchen#kalender') ?>
    </div>
  </div>
</section>
