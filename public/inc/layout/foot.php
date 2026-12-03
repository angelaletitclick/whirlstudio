<?php
$landing = !empty($meta['landing']);
$a = $C['address'];
?>
<?php /* Instagram-Reels über dem Footer auf jeder Seite außer den Rechtsseiten (Nutzer 23.11.2026) */ ?>
<?php if (empty($meta['legal'])) part('reels'); ?>
</main>

<footer class="site-footer" id="kontakt">
  <div class="wrap">
    <?php $tr = $C['studios']['pretty']['review']; ?>
    <?php if (!$landing): ?>
    <div class="site-footer__grid<?= !empty($C['partners']) ? ' site-footer__grid--5' : '' ?>">
      <div>
        <p class="logo logo--footer" role="img" aria-label="WhirlStudio Hamburg"><span class="logo__mark"></span></p>
        <p class="muted"><?= e($C['footer_tagline']) ?></p>
      </div>
      <div>
        <p class="eyebrow"><?= e(t('address')) ?></p>
        <p><?= e($a['street']) ?><br><?= e($a['zip'] . ' ' . $a['city'] . '-' . $a['district']) ?></p>
        <p><a class="link" href="<?= e($a['maps']) ?>" target="_blank" rel="noopener"><?= e(t('maps')) ?></a></p>
      </div>
      <div>
        <p class="eyebrow"><?= e(t('contact')) ?></p>
        <p><?= mail_link('Footer E-Mail') ?><br><?= wa_link('Footer WhatsApp', e(t('wa_write')), 'link') ?></p>
        <?php /* Instagram von WhirlStudio unter Kontakt (Nutzer 03.12.2026), neuer Tab */
        if (!empty($C['reels']['profile'])): ?>
        <p class="eyebrow site-footer__sub"><?= e(t('instagram')) ?></p>
        <ul class="social">
          <li><a href="<?= e($C['reels']['profile']) ?>" target="_blank" rel="noopener"><?= icon('insta') ?><span><?= e('@' . trim(parse_url($C['reels']['profile'], PHP_URL_PATH), '/')) ?></span></a></li>
        </ul>
        <?php endif; ?>
      </div>
      <div>
        <p class="eyebrow"><?= e(t('discover')) ?></p>
        <p>
          <?php foreach ($C['audiences'] as $au): ?><a href="<?= e(url('/' . $au['slug'])) ?>"><?= e($au['nav']) ?></a><br><?php endforeach; ?>
          <?php foreach ($C['studios'] as $st): ?><a href="<?= e(url('/' . $st['slug'])) ?>"><?= e(t('studio')) ?> <?= e($st['name']) ?></a><br><?php endforeach; ?>
          <a href="<?= e(url('/buchen')) ?>" data-track="InitiateCheckout" data-label="Footer"><?= e($C['book_label']) ?></a>
        </p>
      </div>
      <?php if (!empty($C['partners'])): /* Kooperationen (Nutzer 03.12.2026), neuer Tab */ ?>
      <div>
        <p class="eyebrow"><?= e(t('partners')) ?></p>
        <ul class="social">
          <?php foreach ($C['partners'] as $pa): $ig = str_contains($pa['url'], 'instagram.com'); ?>
          <li><a href="<?= e($pa['url']) ?>" target="_blank" rel="noopener"><?= icon($ig ? 'insta' : 'web') ?><span><?= e($pa['name']) ?></span></a><?php if (!empty($pa['text'])): ?> <span class="muted">– <?= e($pa['text']) ?></span><?php endif; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php /* Booking-Bewertung (PRETTY) auf allen Seiten (Nutzer 03.12.2026) */ ?>
    <?php if ($tr): ?>
    <a class="trust" href="<?= e($tr['url']) ?>" target="_blank" rel="noopener">
      <span class="trust__logo" aria-hidden="true">Booking<span>.com</span></span>
      <span class="trust__score"><?= e($tr['score']) ?></span>
      <span class="trust__txt"><strong><?= e($C['trust']['title']) ?>: <?= e($tr['label']) ?></strong>
        <span><?= e(t('trust_meta', ['n' => (int) $tr['count'], 'studio' => 'PRETTY', 'date' => $tr['date']])) ?></span></span>
    </a>
    <?php endif; ?>
    <div class="site-footer__legal">
      <span>© <?= date('Y') ?> WhirlStudio Hamburg</span>
      <nav aria-label="<?= e(t('legal_aria')) ?>">
        <a href="<?= e(url('/impressum')) ?>"><?= e(t('imprint')) ?></a>
        <a href="<?= e(url('/datenschutz')) ?>"><?= e(t('privacy')) ?></a>
        <a href="<?= e(url('/agb')) ?>"><?= e(t('terms')) ?></a>
        <button type="button" class="linklike" data-consent-open><?= e(t('cookie_settings')) ?></button>
      </nav>
    </div>
  </div>
</footer>

<div class="mbar" data-mbar>
  <a class="mbar__book" href="<?= e($landing ? '#kalender' : url('/buchen#kalender')) ?>" data-track="InitiateCheckout" data-label="Mobile Leiste">
    <span><?= e(t('from', ['price' => eur($C['prices']['from'])])) ?></span><strong><?= e($C['book_label']) ?></strong>
  </a>
</div>

<div class="consent" role="dialog" aria-modal="false" aria-labelledby="consent-t" hidden data-consent>
  <p class="consent__t" id="consent-t"><?= e(t('consent_title')) ?></p>
  <p><?= th('consent_text', [
      'pixel' => '<strong>Meta Pixel</strong>',
      'reels' => '<strong>Instagram-Reels</strong>',
      'privacy' => '<a href="' . e(url('/datenschutz')) . '">' . e(t('consent_privacy')) . '</a>',
      'imprint' => '<a href="' . e(url('/impressum')) . '">' . e(t('imprint')) . '</a>',
  ]) ?></p>
  <div class="consent__btns">
    <button type="button" class="btn btn--ghost" data-consent-set="0"><?= e(t('consent_needed')) ?></button>
    <button type="button" class="btn btn--ghost" data-consent-set="1"><?= e(t('consent_all')) ?></button>
  </div>
</div>

<div class="lightbox" hidden data-lightbox>
  <button type="button" class="lightbox__x" aria-label="<?= e(t('close')) ?>" data-lb-close><?= icon('close') ?></button>
  <button type="button" class="lightbox__nav lightbox__prev" aria-label="<?= e(t('img_prev')) ?>" data-lb-prev>‹</button>
  <img alt="" data-lb-img>
  <p class="lightbox__cap" data-lb-cap></p>
  <button type="button" class="lightbox__nav lightbox__next" aria-label="<?= e(t('img_next')) ?>" data-lb-next>›</button>
</div>

<?php /* Sprachwahl beim ersten Besuch (Nutzer 03.12.2026). main.js zeigt den Dialog, solange ws_lang im Browser fehlt. */ ?>
<dialog class="langpick" aria-labelledby="langpick-t" data-langpick>
  <p class="logo langpick__logo" aria-hidden="true"><span class="logo__mark"></span></p>
  <h2 class="h3 langpick__t" id="langpick-t"><?php foreach (LANGS as $code => $L): ?><span lang="<?= e($code) ?>"><?= e(t_in($code, 'lang_label')) ?></span><?php endforeach; ?></h2>
  <ul class="langpick__list">
    <?php foreach (LANGS as $code => $L): ?>
    <li><a class="langpick__opt" href="<?= e(lang_url($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>" data-lang-set="<?= e($code) ?>"><?= flag($code) ?><span><?= e($L['name']) ?></span></a></li>
    <?php endforeach; ?>
  </ul>
</dialog>

<?php if (DESIGN_SWITCH): ?>
<div class="dswitch" aria-label="Design-Varianten (nur Testphase)">
  <span>Design</span>
  <?php foreach (DESIGNS as $k => $label): ?>
    <a href="?design=<?= e($k) ?>" class="<?= $k === $design ? 'on' : '' ?>" title="<?= e($label) ?>"><?= e(ucfirst($k)) ?></a>
  <?php endforeach; ?>
  <?php foreach (array_unique($GLOBALS['switch_groups']) as $g): $cfg = TEST_VARIANTS[$g]; ?>
    <span><?= e($cfg['label']) ?></span>
    <?php foreach ($cfg['opts'] as $k => $label): ?>
      <a href="?<?= e($g) ?>=<?= e($k) ?>#<?= e($cfg['anchor']) ?>" class="<?= $k === $GLOBALS['variant'][$g] ? 'on' : '' ?>" title="<?= e($label) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
