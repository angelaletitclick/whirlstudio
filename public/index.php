<?php
require __DIR__ . '/inc/bootstrap.php';
$h = $C['hero'];
$i = $C['intro'];

page_start([
    'title' => t('home_title'),
    'description' => t('home_desc', ['capacity' => $C['capacity']['label'], 'price' => eur($C['prices']['from']), 'checkin' => $C['times']['checkin']]),
    'path' => '/',
]);
?>

<section class="hero hero--home">
  <?php /* Ein festes Titelbild (Nutzer 18.11.2026) statt Wechsel VIBE/PRETTY mit „Im Bild“-Hinweis */ ?>
  <div class="hero__bg">
    <?= img($h['image'], $h['image_alt'], '100vw', ['eager' => true, 'lazy' => false, 'mobile' => $h['image_m']]) ?>
  </div>
  <div class="wrap hero__in">
    <p class="eyebrow"><?= hl($h['eyebrow']) ?></p>
    <h1 class="h1"><?= hl($h['title']) ?></h1>
    <?= hero_lead($h['lead'], $h['lead_short'] ?? null) ?>
    <div class="btns">
      <?= book_btn('Hero') ?>
      <a class="btn btn--ghost" href="#studios"><?= e(t('see_studios')) ?></a>
    </div>
    <ul class="hero__facts">
      <li><?= e(t('from_night', ['price' => eur($C['prices']['from'])])) ?></li>
      <?php foreach ($C['hero_facts'] as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="sec intro">
  <div class="wrap intro__grid">
    <div class="intro__text">
      <p class="eyebrow"><?= e($i['eyebrow']) ?></p>
      <h2 class="h2"><?= hl($i['title']) ?></h2>
      <?php foreach ($i['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
    <div class="intro__media">
      <div class="intro__img1"><?= img('romantik-hochkant', t('alt_strawberries'), '(min-width: 900px) 30vw, 70vw') ?></div>
      <div class="intro__img2"><?= img('rosenbett', t('alt_rosebed'), '(min-width: 900px) 25vw, 60vw') ?></div>
    </div>
  </div>
</section>

<?php part('audiences'); ?>

<section class="sec sec--dark" id="studios">
  <div class="wrap">
    <?php part('head', ['eyebrow' => $C['studios_intro']['eyebrow'], 'title' => $C['studios_intro']['title'], 'text' => $C['studios_intro']['text'], 'center' => true]); ?>
    <?php part('studio-cards'); ?>
    <div class="center"><?php part('review', ['r' => $C['studios']['pretty']['review'], 'studio' => 'PRETTY']); ?></div>
  </div>
</section>

<?php part('guest-reviews', ['slider' => true]); /* erscheint, sobald $C['guest_reviews'] gefüllt ist */ ?>

<?php $GLOBALS['switch_groups'][] = 'liste';
  // Feste Liste aus content.php ('auszeit'), die ersten drei groß
  $A = $C['auszeit'];
  // Standard ('o'): 3 große Punkte + „Außerdem“ (Variante D). Andere Varianten weiter über ?liste= testbar.
  $lv = $liste === 'o' ? 'd' : $liste;
?>
<section class="sec sec--alt<?= $lv === 'c' ? ' sec--flush' : '' ?>" id="infos">
  <span id="warum"></span>
  <div class="wrap">
    <?php part('reasons', [
        'variant' => $lv, 'items' => $A['items'], 'top' => 3, 'image' => 'ws-17',
        'title' => $A['title'], 'text' => $A['text'],
    ]); ?>
  </div>
</section>

<?php part('strip', ['items' => [['ws-17', 'Wohnzimmer', 'VIBE'], ['pretty-5', 'Esszimmer', 'PRETTY'], ['ws-28', 'Schlafzimmer', 'VIBE'], ['ws-24', 'Küche', 'VIBE']]]); ?>

<section class="sec sec--sun" id="preise">
  <div class="wrap">
    <?php part('head', ['title' => t('prices'), 'text' => t('prices_text'), 'center' => true]); ?>
    <?php part('prices'); ?>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <?php part('head', ['title' => t('steps_title'), 'text' => t('steps_text')]); ?>
    <?php part('steps'); ?>
  </div>
</section>

<section class="sec sec--alt" id="faq">
  <div class="wrap">
    <?php part('head', ['title' => t('faq'), 'text' => t('faq_text')]); ?>
    <?php /* Drei Themen aus faq_groups nebeneinander (Nutzer 10.12.2026), ohne die lange Endreinigungs-Regel; volle Liste auf /fragen */
    $homeFaq = [];
    foreach ($C['faq_groups'] as [$cat, $keys]) $homeFaq[] = [t($cat), array_values(array_diff($keys, ['reinigung']))]; ?>
    <div class="faq-groups">
    <?php foreach ($homeFaq as [$cat, $keys]): ?>
      <div class="faq-group">
        <h3 class="h3 faq__cat"><?= e($cat) ?></h3>
        <?php part('faq', ['keys' => $keys, 'tag' => 'h4', 'schema' => false]); ?>
      </div>
    <?php endforeach; ?>
    </div>
    <p class="muted faq-groups__more"><?= e(t('faq_ask')) ?> <?= mail_link('FAQ E-Mail', null, 'link-u') ?> · <a class="link" href="<?= e(url('/fragen')) ?>"><?= e(t('faq_all')) ?> <?= icon('arrow') ?></a></p>
    <?= faq_schema(array_merge(...array_map(fn($g) => array_values(array_filter(array_map(fn($k) => $C['faq'][$k] ?? null, $g[1]))), $homeFaq))) ?>
  </div>
</section>

<?php part('location'); ?>
<?php part('closing'); ?>

<?php page_end(); ?>
