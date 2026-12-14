<?php
declare(strict_types=1);

/* ---------- Konfiguration ---------- */
const SITE_URL = 'https://www.whirlstudio.de';
// Testphase: noindex. Seit 23.11.2026 live (Nutzer).
const STAGING = false;
// Seit Feedback 05.11.2026 ist „bunt“ das Design (Überschriften: Barlow Condensed wie im Logo, Text: DM Sans).
// Die Testdesigns (editorial, flamingo, lagune, showa, bordeaux, rosasee, impeccable, fotoautomat, bunt-poliert,
// salon, atelier, nocturne) wurden am 18.11.2026 auf Nutzerwunsch entfernt; sie liegen noch in der Git-Historie.
const DESIGN_SWITCH = false;
// Nur auf dem lokalen Testserver (php -S): Entwürfe der Anlassseiten wie freigegeben verlinken (Menü, Kapseln,
// „Eure Anlässe“), damit man die Wege dorthin sieht. Auf IONOS (Apache) immer aus. Sitemap/hreflang bleiben unberührt.
const LOCAL_PREVIEW = PHP_SAPI === 'cli-server';
const DESIGNS = [
    'bunt' => 'Bunt – fröhlich & hell',
];
const DESIGNS_ED = [];
const DEFAULT_DESIGN = 'bunt';

/* ---------- Sprachen (Nutzer 03.12.2026) ----------
   Deutsch ohne Präfix, die anderen unter /en/, /tr/, /ru/ (Regeln in .htaccess und tools/router.php).
   Deutsch ist die Quelle (content.php); inc/lang/<code>.php überschreibt nur die Texte. */
const LANGS = [
    'de' => ['name' => 'Deutsch', 'short' => 'DE', 'locale' => 'de_DE', 'flag' => 'de'],
    'en' => ['name' => 'English', 'short' => 'EN', 'locale' => 'en_GB', 'flag' => 'gb'],
    'tr' => ['name' => 'Türkçe',  'short' => 'TR', 'locale' => 'tr_TR', 'flag' => 'tr'],
    'ru' => ['name' => 'Русский', 'short' => 'RU', 'locale' => 'ru_RU', 'flag' => 'ru'],
];
$REQ_PATH = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$LANG = preg_match('#^/(en|tr|ru)(?:/|$)#', $REQ_PATH, $m) ? $m[1] : 'de';
// Pfad ohne Sprachpräfix, z. B. /en/pretty → /pretty
$BASE_PATH = $LANG === 'de' ? $REQ_PATH : (substr($REQ_PATH, 3) ?: '/');

$C_DE = require __DIR__ . '/content.php';
$C    = $LANG === 'de' ? $C_DE : array_replace_recursive($C_DE, require __DIR__ . '/lang/' . $LANG . '.php');
$IMG  = require __DIR__ . '/images.php';

/* ---------- Design-Variante (nur Test) ---------- */
$design = DEFAULT_DESIGN;
if (DESIGN_SWITCH) {
    $req = $_GET['design'] ?? $_COOKIE['ws_design'] ?? '';
    if (is_string($req) && isset(DESIGNS[$req])) {
        $design = $req;
        if (($_GET['design'] ?? null) === $req) {
            setcookie('ws_design', $req, ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
        }
    }
}

/* ---------- Test: Darstellungsvarianten (nur solange DESIGN_SWITCH an ist) ----------
   liste:   „Warum WhirlStudio“ (/paare, /gruppen) und „Alles für eure Auszeit“ (Startseite)
   galerie: Bilder auf den Studio-Seiten (/pretty, /vibe)
   Die Seite meldet über $GLOBALS['switch_groups'][] = 'liste', welche Gruppen der Umschalter zeigt. */
const TEST_VARIANTS = [
    'liste'   => ['label' => 'Liste',   'anchor' => 'warum',   'opts' => ['o' => 'Original', 'a' => 'A Raster', 'b' => 'B Datenblatt', 'c' => 'C Bild', 'd' => 'D Groß/klein', 'e' => 'E Aufklappen']],
    'galerie' => ['label' => 'Galerie', 'anchor' => 'bilder',  'opts' => ['o' => 'Original', 'a' => 'A Filmstreifen', 'b' => 'B Raster', 'c' => 'C Collage', 'd' => 'D Bühne']],
];
$variant = [];
foreach (TEST_VARIANTS as $key => $cfg) {
    $variant[$key] = 'o';
    if (!DESIGN_SWITCH) continue;
    $req = $_GET[$key] ?? $_COOKIE['ws_' . $key] ?? '';
    if (is_string($req) && isset($cfg['opts'][$req])) {
        $variant[$key] = $req;
        if (($_GET[$key] ?? null) === $req) {
            setcookie('ws_' . $key, $req, ['expires' => time() + 86400 * 30, 'path' => '/', 'samesite' => 'Lax']);
        }
    }
}
$liste = $variant['liste'];
$GLOBALS['switch_groups'] = [];

/* ---------- Helfer ---------- */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function eur(int $n): string
{
    global $LANG;
    return $LANG === 'en' ? '€' . number_format($n) : number_format($n, 0, ',', '.') . ' €';
}

/** Oberflächentext aus $C['ui'] (Deutsch in content.php, Übersetzung in inc/lang/*.php). {name} wird durch $vars ersetzt. Nicht escapt. */
function t(string $key, array $vars = []): string
{
    global $C, $C_DE;
    $s = $C['ui'][$key] ?? $C_DE['ui'][$key] ?? $key;
    return $vars ? strtr($s, array_combine(array_map(fn($k) => '{' . $k . '}', array_keys($vars)), array_map('strval', $vars))) : $s;
}

/** Oberflächentext in einer bestimmten Sprache (Sprachwahl-Dialog) */
function t_in(string $lang, string $key): string
{
    global $C_DE;
    static $ui = [];
    $ui[$lang] ??= $lang === 'de' ? $C_DE['ui'] : (require __DIR__ . '/lang/' . $lang . '.php')['ui'] ?? [];
    return $ui[$lang][$key] ?? $C_DE['ui'][$key] ?? $key;
}

/** Wie t(), aber escapt; $html setzt fertiges HTML für {name} ein (z. B. Links). */
function th(string $key, array $html = []): string
{
    $s = e(t($key));
    return $html ? strtr($s, array_combine(array_map(fn($k) => '{' . $k . '}', array_keys($html)), array_values($html))) : $s;
}

/** Interner Link in der aktuellen Sprache: url('/pretty') → /en/pretty */
function url(string $path): string
{
    global $LANG;
    if ($LANG === 'de' || !str_starts_with($path, '/') || str_starts_with($path, '//')) return $path;
    // Schon mit Sprachpräfix (z. B. doppelt über book_btn) – nicht nochmal davorsetzen (sonst /en/en/buchen = 404)
    if ($path === '/' . $LANG || str_starts_with($path, '/' . $LANG . '/')) return $path;
    return '/' . $LANG . ($path === '/' ? '/' : $path);
}

/** Dieselbe Seite in Sprache $lang. $path = Pfad ohne Präfix (Standard: aktuelle Seite inkl. Query). */
function lang_url(string $lang, ?string $path = null): string
{
    global $BASE_PATH;
    if ($path === null) {
        $q = $_SERVER['QUERY_STRING'] ?? '';
        // Interne Parameter aus den Rewrite-Regeln nicht mitnehmen
        parse_str($q, $qs);
        unset($qs['s'], $qs['z'], $qs['l'], $qs['vorschau']);
        $path = $BASE_PATH . ($qs ? '?' . http_build_query($qs) : '');
    }
    return $lang === 'de' ? $path : '/' . $lang . ($path === '/' ? '/' : $path);
}

/** Rohdaten einer Sprachdatei (inc/lang/<code>.php), für Deutsch leer. */
function lang_data(string $lang): array
{
    static $cache = [];
    if ($lang === 'de' || !isset(LANGS[$lang])) return [];
    return $cache[$lang] ??= (require __DIR__ . '/lang/' . $lang . '.php');
}

/** Anlassseiten (SEO-Fahrplan 12/2026), die online sind: [slug => [Sprachen]].
 *  Online = in content.php 'landings' mit 'live' => true. Deutsch immer, andere Sprachen nur,
 *  wenn inc/lang/<code>.php den Eintrag 'landings' => [slug => …] enthält (sonst 404 in dieser Sprache). */
function landing_pages(): array
{
    global $C_DE;
    $out = [];
    foreach ($C_DE['landings'] ?? [] as $slug => $L) {
        if (empty($L['live'])) continue;
        $out[$slug] = array_values(array_filter(array_keys(LANGS), fn($c) => $c === 'de' || isset(lang_data($c)['landings'][$slug])));
    }
    return $out;
}

/** Freigegebene Anlassseiten, die es in der aktuellen Sprache gibt: [slug => Inhalte (übersetzt)].
 *  $audience = nur die für /paare bzw. /gruppen, $menuOnly = nur die mit 'menu' => true. */
function landing_links(?string $audience = null, bool $menuOnly = false): array
{
    global $C, $C_DE, $LANG;
    $out = [];
    $pages = landing_pages();
    if (LOCAL_PREVIEW) {
        foreach ($C_DE['landings'] ?? [] as $slug => $_) {
            $pages[$slug] ??= array_values(array_filter(array_keys(LANGS), fn($c) => $c === 'de' || isset(lang_data($c)['landings'][$slug])));
        }
    }
    foreach ($pages as $slug => $langs) {
        $L = $C['landings'][$slug];
        if (!in_array($LANG, $langs, true)) continue;
        if ($menuOnly && empty($L['menu'])) continue;
        if ($audience !== null && !in_array($audience, $L['audience'] ?? [], true)) continue;
        $out[$slug] = $L;
    }
    return $out;
}

/** Anlass-Kapseln einer Zielgruppe, zu denen eine freigegebene Anlassseite gehört: [Index in occasions => URL].
 *  Zuordnung über 'chip' in landings (deutscher Kapseltext, Reihenfolge der Kapseln ist in allen Sprachen gleich). */
function occasion_links(string $audience): array
{
    global $C_DE;
    $out = [];
    foreach (landing_links($audience) as $slug => $L) {
        $i = array_search($C_DE['landings'][$slug]['chip'] ?? null, $C_DE['audiences'][$audience]['occasions'] ?? [], true);
        if ($i !== false) $out[$i] = url('/' . $slug);
    }
    return $out;
}

/** Raumname (Bildunterschriften) übersetzen; Deutsch ist der Schlüssel. */
function room(string $de): string
{
    global $C;
    return $C['rooms'][$de] ?? $de;
}

/** Credit eines Bildes als Text (Instagram-Handle, z. B. „@juliawondershow“) oder '' (Liste in $C['credits']) */
function credit(string $img): string
{
    global $C;
    foreach ($C['credits'] ?? [] as $c) {
        if (in_array($img, $c['images'], true)) return $c['name'];
    }
    return '';
}

/** Instagram-Link eines Bildes (aus $C['credits']) oder '' */
function credit_url(string $img): string
{
    global $C;
    foreach ($C['credits'] ?? [] as $c) {
        if (in_array($img, $c['images'], true)) return $c['url'];
    }
    return '';
}

/** Credit als Link in neuem Tab (Nutzer 03.12.2026), z. B. in Bildunterschriften */
function credit_link(string $img): string
{
    $name = credit($img);
    if ($name === '') return '';
    return '<a class="credit" href="' . e(credit_url($img)) . '" target="_blank" rel="noopener">' . e($name) . '</a>';
}

/** Flagge als Bild (assets/flags/*.svg, 3:2) */
function flag(string $lang): string
{
    return '<img class="flag" src="/assets/flags/' . e(LANGS[$lang]['flag']) . '.svg" alt="" width="24" height="16">';
}

function asset(string $path): string
{
    $file = __DIR__ . '/../' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return '/' . ltrim($path, '/') . '?v=' . $v;
}

/** Responsives Bild aus dem Manifest. $mobile = optionales Hochformat für schmale Screens. */
function img(string $name, string $alt, string $sizes = '100vw', array $o = []): string
{
    global $IMG;
    if (!isset($IMG[$name])) {
        return '<!-- Bild fehlt: ' . e($name) . ' -->';
    }
    $set = $IMG[$name];
    $srcset = implode(', ', array_map(fn($v) => '/img/' . $v[2] . ' ' . $v[0] . 'w', $set));
    $mid = $set[min(1, count($set) - 1)];
    $attrs = sprintf(
        'src="/img/%s" srcset="%s" sizes="%s" width="%d" height="%d" alt="%s" decoding="async"%s%s',
        e($mid[2]), e($srcset), e($sizes), $mid[0], $mid[1], e($alt),
        !empty($o['eager']) ? ' fetchpriority="high"' : (($o['lazy'] ?? true) ? ' loading="lazy"' : ''),
        !empty($o['class']) ? ' class="' . e($o['class']) . '"' : ''
    );
    if (!empty($o['mobile']) && isset($IMG[$o['mobile']])) {
        $m = $IMG[$o['mobile']];
        $msrc = implode(', ', array_map(fn($v) => '/img/' . $v[2] . ' ' . $v[0] . 'w', $m));
        return '<picture><source media="(max-width: 700px) and (orientation: portrait)" srcset="' . e($msrc) . '" sizes="100vw"><img ' . $attrs . '></picture>';
    }
    return '<img ' . $attrs . '>';
}

/** E-Mail-Link mit Tracking (ersetzt seit 23.11.2026 die Telefon-Links). $label = Tracking-Label, $text = sichtbarer Text (Standard: Adresse). */
function mail_link(string $label, ?string $text = null, string $class = ''): string
{
    global $C;
    return sprintf(
        '<a%s href="mailto:%s" data-track="Contact" data-label="%s">%s</a>',
        $class !== '' ? ' class="' . e($class) . '"' : '',
        e($C['contact']['email']), e($label), $text ?? e($C['contact']['email'])
    );
}

/** WhatsApp-Link mit Tracking (Nutzer 25.11.2026). Nummer aus $C['contact']['whatsapp'], wird nicht als Text angezeigt. */
function wa_link(string $label, string $text = 'Per WhatsApp', string $class = ''): string
{
    global $C;
    if (empty($C['contact']['whatsapp'])) return '';
    return sprintf(
        '<a%s href="https://wa.me/%s" target="_blank" rel="noopener" data-track="Contact" data-label="%s">%s</a>',
        $class !== '' ? ' class="' . e($class) . '"' : '',
        e($C['contact']['whatsapp']), e($label), $text
    );
}

/** Buchungs-Button mit Tracking. Überall gleicher Text ($C['book_label']) und gleiche Optik (.btn--book).
 *  $trackLabel = Herkunft fürs Tracking, $href = Ziel, $extra = zusätzliche Klassen (z. B. 'btn--sm'),
 *  $attrs = zusätzliche Attribute (z. B. target für den Smoobu-Fallback). */
function book_btn(string $trackLabel, string $href = '/buchen#kalender', string $extra = '', array $attrs = []): string
{
    global $C;
    $more = '';
    foreach ($attrs as $k => $v) {
        $more .= ' ' . e($k) . '="' . e($v) . '"';
    }
    return sprintf(
        '<a class="btn btn--book%s" href="%s" data-track="InitiateCheckout" data-label="%s"%s>%s</a>',
        $extra !== '' ? ' ' . e($extra) : '', e(url($href)), e($trackLabel), $more, e($C['book_label'])
    );
}

function icon(string $name): string
{
    $p = [
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.3.2 2.5.6 3.6a1 1 0 0 1-.3 1Z" fill="none" stroke="currentColor" stroke-width="1.4"/>',
        'pin'   => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z" fill="none" stroke="currentColor" stroke-width="1.4"/><circle cx="12" cy="9.5" r="2.5" fill="none" stroke="currentColor" stroke-width="1.4"/>',
        'arrow' => '<path d="M4 12h15m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.4"/>',
        'star'  => '<path d="m12 3 2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1-5.4 3.1 1.3-6L3.3 9.2l6.1-.6Z" fill="currentColor"/>',
        'plus'  => '<path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.4"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.4"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'prev'  => '<path d="m15 5-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'next'  => '<path d="m9 5 7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
        'play'  => '<path d="M8 5.5v13l10.5-6.5Z" fill="currentColor"/>',
        'insta' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
        'web'   => '<circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/><ellipse cx="12" cy="12" rx="3.6" ry="8.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3.5 12h17" fill="none" stroke="currentColor" stroke-width="1.6"/>',
        'menu'  => '<path d="M4 8h16M4 16h16" stroke="currentColor" stroke-width="1.4"/>',
    ];
    return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($p[$name] ?? '') . '</svg>';
}

/** Seitenrahmen */
function page_start(array $meta): void
{
    global $C, $design, $LANG;
    require __DIR__ . '/layout/head.php';
}

function page_end(array $meta = []): void
{
    global $C, $design, $LANG;
    require __DIR__ . '/layout/foot.php';
}

function part(string $name, array $vars = []): void
{
    global $C, $C_DE, $LANG;
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/parts/' . $name . '.php';
}

/** Hebt die Schlüsselwörter hervor (Nutzer 18.11.2026): „Whirlpool“, „Private Spa“, „privates Spa“ usw.,
 *  jeweils mit vorangestelltem „privat…/eigen…“, falls vorhanden. Gibt fertiges, escaptes HTML zurück. */
function hl(?string $s): string
{
    global $LANG;
    // Je Sprache dieselben Begriffe (Whirlpool/Jakuzi/Джакузи, Spa), mit „privat/eigen“ davor, falls vorhanden
    $re = [
        'de' => '/(?<![\p{L}-])((?:privat|eigen)(?:e[mnrs]?)?\s+)?(Whirlpool|Spa)(?![\p{L}-])/iu',
        'en' => '/(?<![\p{L}-])((?:private|own)\s+)?(whirlpool|spa)(?![\p{L}-])/iu',
        'tr' => '/(?<![\p{L}-])((?:özel|kendi)\s+)?(jakuzi\p{L}*|spa)(?![\p{L}-])/iu',
        'ru' => '/(?<![\p{L}-])((?:собственн|личн|приватн|частн)\p{L}*\s+)?(джакузи|спа)(?!\p{L})/iu',
    ];
    return preg_replace($re[$LANG] ?? $re['de'], '<mark class="hl">$0</mark>', e($s));
}

/** Hero-Untertitel: höchstens zwei Zeilen. Auf schmalen Bildschirmen die Kurzfassung ($short), falls vorhanden. */
function hero_lead(string $long, ?string $short = null): string
{
    if ($short === null || $short === '') {
        return '<p class="hero__lead">' . hl($long) . '</p>';
    }
    return '<p class="hero__lead"><span class="lead-l">' . hl($long) . '</span><span class="lead-s">' . hl($short) . '</span></p>';
}
