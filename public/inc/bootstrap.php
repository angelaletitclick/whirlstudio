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
const DESIGNS = [
    'bunt' => 'Bunt – fröhlich & hell',
];
const DESIGNS_ED = [];
const DEFAULT_DESIGN = 'bunt';

$C   = require __DIR__ . '/content.php';
$IMG = require __DIR__ . '/images.php';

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
    return number_format($n, 0, ',', '.') . ' €';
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
        $extra !== '' ? ' ' . e($extra) : '', e($href), e($trackLabel), $more, e($C['book_label'])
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
        'menu'  => '<path d="M4 8h16M4 16h16" stroke="currentColor" stroke-width="1.4"/>',
    ];
    return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ($p[$name] ?? '') . '</svg>';
}

/** Seitenrahmen */
function page_start(array $meta): void
{
    global $C, $design;
    require __DIR__ . '/layout/head.php';
}

function page_end(array $meta = []): void
{
    global $C, $design;
    require __DIR__ . '/layout/foot.php';
}

function part(string $name, array $vars = []): void
{
    global $C;
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/parts/' . $name . '.php';
}

/** Hebt die Schlüsselwörter hervor (Nutzer 18.11.2026): „Whirlpool“, „Private Spa“, „privates Spa“ usw.,
 *  jeweils mit vorangestelltem „privat…/eigen…“, falls vorhanden. Gibt fertiges, escaptes HTML zurück. */
function hl(?string $s): string
{
    return preg_replace(
        '/(?<![\p{L}-])((?:privat|eigen)(?:e[mnrs]?)?\s+)?(Whirlpool|Spa)(?![\p{L}-])/iu',
        '<mark class="hl">$0</mark>',
        e($s)
    );
}

/** Hero-Untertitel: höchstens zwei Zeilen. Auf schmalen Bildschirmen die Kurzfassung ($short), falls vorhanden. */
function hero_lead(string $long, ?string $short = null): string
{
    if ($short === null || $short === '') {
        return '<p class="hero__lead">' . hl($long) . '</p>';
    }
    return '<p class="hero__lead"><span class="lead-l">' . hl($long) . '</span><span class="lead-s">' . hl($short) . '</span></p>';
}
