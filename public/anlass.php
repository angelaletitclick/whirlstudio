<?php
/**
 * Anlassseite für eine Kaufsuche, z. B. /valentinstag-hamburg (SEO-Fahrplan 12/2026, „Money Page“, Tabelle 4).
 * Inhalte: content.php → 'landings'. Aufbau: oben verkaufen (Suchbegriff in H1, Nutzen, Preis, Booking-Note, Termin buchen),
 * darunter Einleitung, Ideen (eigene Texte je Anlass), Studios, Kalender, Termine/Preise (wie überall weiter unten), Gästestimmen, Ablauf, FAQ.
 * Nicht freigegeben ('live' => false): nur mit ?vorschau=1 (lokal mit php -S auch ohne), dann noindex.
 */
require __DIR__ . '/inc/bootstrap.php';

$slug = $_GET['l'] ?? '';
$L = (is_string($slug) && isset($C['landings'][$slug])) ? $C['landings'][$slug] : null;
$langs = landing_pages()[$slug] ?? null;
$preview = $L && !$langs && (isset($_GET['vorschau']) || LOCAL_PREVIEW) && ($LANG === 'de' || isset(lang_data($LANG)['landings'][$slug]));
if (!$L || (!$preview && !in_array($LANG, $langs ?? [], true))) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$LDE = $C_DE['landings'][$slug]; // Tracking-Labels bleiben deutsch

// Platzhalter in den Texten füllen (Preise und Zeiten nur aus content.php)
$cards = $C['prices']['groups'][0]['cards'];      // 2 Personen
$gcards = $C['prices']['groups'][1]['cards'] ?? $cards; // bis zu 8 Personen
$fill = fn(string $s) => strtr($s, [
    '{price_week}' => eur($cards[0]['amount']),
    '{price_weekend}' => eur($cards[1]['amount'] ?? $cards[0]['amount']),
    '{price_group}' => eur($gcards[0]['amount']),
    '{price_group_weekend}' => eur($gcards[1]['amount'] ?? $gcards[0]['amount']),
    '{price_group_pp}' => eur((int) ceil($gcards[0]['amount'] / max(1, $C['capacity']['max']))),
    '{capacity}' => $C['capacity']['label'],
    '{checkin}' => $C['times']['checkin'],
    '{checkout}' => $C['times']['checkout'],
]);

// Ideen: eigene Punkte der Seite (why.items). Ersatzweise Punkte aus 'auszeit' nach why.first (über die deutschen Titel).
$why = array_map(fn($it) => ['title' => $fill($it['title']), 'text' => $fill($it['text'])], $L['why']['items'] ?? []);
if (!$why) {
    $deTitles = array_column($C_DE['auszeit']['items'], 'title');
    foreach ($LDE['why']['first'] ?? [] as $t) {
        $k = array_search($t, $deTitles, true);
        if ($k !== false) $why[] = $C['auszeit']['items'][$k];
    }
}

$faqExtra = array_map(fn($f) => ['q' => $fill($f['q']), 'a' => $fill($f['a'])], $L['faq_extra'] ?? []);

page_start([
    'title' => $fill($L['title']),
    'description' => $fill($L['description']),
    'path' => '/' . $slug,
    'langs' => $preview ? [$LANG] : $langs,
    'noindex' => $preview,
    'view' => 'Anlass ' . $LDE['nav'],
    'crumb' => $L['nav'],
    'og' => $IMG[$L['hero']][1][2] ?? null,
]);
?>

<?php if ($preview): ?>
<p class="preview-note" role="status"><?= e(t('preview_note')) ?></p>
<?php endif; ?>

<section class="hero hero--studio hero--anlass<?= !empty($L['hero_dim']) ? ' hero--dim' : '' ?>">
  <div class="hero__bg"><?= img($L['hero'], $L['hero_alt'], '100vw', ['eager' => true, 'mobile' => $L['hero_m'] ?? null]) ?></div>
  <div class="wrap hero__in">
    <p class="eyebrow"><?= hl($L['eyebrow']) ?></p>
    <h1 class="h1"><?= hl($fill($L['h1'])) ?></h1>
    <?= hero_lead($fill($L['lead']), isset($L['lead_short']) ? $fill($L['lead_short']) : null) ?>
    <div class="btns">
      <?= book_btn('Anlass Hero ' . $LDE['nav'], '#kalender') ?>
      <a class="btn btn--ghost" href="#studios"><?= e(t('see_studios')) ?></a>
    </div>
    <ul class="hero__facts">
      <li><?= e(t('from_night', ['price' => eur($C['prices']['from'])])) ?></li>
      <li><?= e(t('from_night_group', ['price' => eur($C['prices']['from_group']), 'max' => $C['capacity']['max']])) ?></li>
      <?php foreach ($C['hero_facts'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
    </ul>
    <div class="hero__review"><?php part('review', ['r' => $C['studios']['pretty']['review'], 'studio' => 'PRETTY']); ?></div>
  </div>
</section>


<?php if (!empty($L['intro'])): $I = $L['intro']; ?>
<section class="sec intro">
  <div class="wrap intro__grid">
    <div class="intro__text">
      <p class="eyebrow"><?= e($L['nav']) ?></p>
      <h2 class="h2"><?= hl($fill($I['title'])) ?></h2>
      <?php foreach ($I['paras'] as $p): ?><p><?= e($fill($p)) ?></p><?php endforeach; ?>
    </div>
    <?php if (!empty($I['images'])): [$i1, $i2] = $I['images']; ?>
    <div class="intro__media">
      <div class="intro__img1"><?= img($i1[0], $i1[1], '(min-width: 900px) 30vw, 70vw') ?></div>
      <div class="intro__img2"><?= img($i2[0], $i2[1], '(min-width: 900px) 25vw, 60vw') ?></div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($why): ?>
<section class="sec<?= !empty($L['intro']) ? ' sec--alt' : '' ?>" id="warum">
  <div class="wrap">
    <?php part('why', [
        'title' => $fill($L['why']['title']), 'occasions' => [], 'items' => $why,
        'image' => $L['why']['image'] ?? null, 'image_alt' => $L['why']['image_alt'] ?? '',
    ]); ?>
  </div>
</section>
<?php endif; ?>

<section class="sec sec--dark" id="studios">
  <div class="wrap">
    <?php part('head', ['title' => $C['studios_intro']['title'], 'text' => $C['studios_intro']['text'], 'center' => true]); ?>
    <?php part('studio-cards'); ?>
  </div>
</section>

<section class="sec" id="kalender-sec">
  <div class="wrap">
    <?php part('head', ['title' => t('free_dates'), 'center' => true]); ?>
    <?php part('smoobu', ['url' => $C['smoobu']['all'], 'id' => 'apartmentIframeAll']); ?>
  </div>
</section>

<?php if (!empty($L['dates'])): $D = $L['dates']; /* Termine mit Preis (z. B. Valentinstag) statt der allgemeinen Preiskarten, an derselben Stelle */ ?>
<section class="sec sec--sun" id="preise">
  <div class="wrap">
    <?php part('head', ['title' => $fill($D['title']), 'text' => $fill($D['text'] ?? ''), 'center' => true]); ?>
    <div class="prices">
    <?php foreach ($D['items'] as $i => $d): $card = $cards[$d['card']] ?? $cards[0]; ?>
      <div class="price">
        <p class="eyebrow"><?= e($d['tag']) ?></p>
        <p class="price__amount"><?= e(eur($card['amount'])) ?></p>
        <p class="price__label"><?= e($card['label']) ?></p>
        <p class="price__days"><?= e($d['when']) ?></p>
        <?= book_btn('Anlass Termin ' . ($i + 1) . ' ' . $LDE['nav'], '#kalender') ?>
      </div>
    <?php endforeach; ?>
    </div>
    <p class="prices__note"><?= th('prices_note', [
        'note' => e($C['prices']['note']), 'capacity' => e($C['capacity']['label']),
        'wa' => wa_link('Anlass Preise WhatsApp ' . $LDE['nav'], e(t('via_wa')), 'link-u'),
        'mail' => mail_link('Anlass Preise E-Mail ' . $LDE['nav'], null, 'link-u'),
    ]) ?> <?= e($fill($D['note'] ?? '')) ?></p>
  </div>
</section>
<?php else: ?>
<section class="sec sec--sun" id="preise">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'center' => true]); ?>
    <?php part('prices', ['book' => '#kalender']); ?>
  </div>
</section>
<?php endif; ?>

<?php part('guest-reviews', ['slider' => true]); ?>

<section class="sec">
  <div class="wrap">
    <?php part('head', ['title' => t('steps_title'), 'text' => t('steps_text')]); ?>
    <?php part('steps'); ?>
  </div>
</section>

<section class="sec sec--alt" id="faq">
  <div class="wrap split">
    <div>
      <?php part('head', ['title' => t('faq'), 'text' => t('faq_short')]); ?>
      <p class="faq__contact"><?= e(t('faq_ask')) ?>
        <?= wa_link('Anlass WhatsApp ' . $LDE['nav'], e(t('via_wa')), 'btn btn--line') ?>
        <?= mail_link('Anlass E-Mail ' . $LDE['nav'], e(t('via_mail')), 'btn btn--line') ?></p>
      <p><a class="link" href="<?= e(url('/fragen')) ?>"><?= e(t('faq_all')) ?> <?= icon('arrow') ?></a></p>
    </div>
    <?php part('faq', ['keys' => $L['faq'] ?? [], 'extra' => $faqExtra]); ?>
  </div>
</section>

<?php part('closing', ['image' => $L['closing_image'] ?? $L['hero'], 'alt' => $L['closing_alt'] ?? $L['hero_alt'],'book' => '#kalender', 'eyebrow' => $L['nav'], 'title' => $fill($L['closing'])]); ?>

<?php page_end(); ?>
