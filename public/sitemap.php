<?php
/**
 * XML-Sitemap, erreichbar als /sitemap.xml (Regel in .htaccess und tools/router.php).
 * Wird aus content.php erzeugt: neue Studios, Zielgruppen und Anlassseiten erscheinen automatisch.
 * Jede Seite mit allen Sprachfassungen (hreflang), Rechtstexte nur auf Deutsch (es gibt sie nur auf Deutsch).
 * SEO-Fahrplan 12/2026, Schritt 2 und 6.
 */
require __DIR__ . '/inc/bootstrap.php';

$inc = __DIR__ . '/inc';
// Letzte Änderung: jüngste der Dateien, aus denen die Seite entsteht
$mtime = fn(array $files) => max(array_map(fn($f) => is_file($f) ? filemtime($f) : 0, $files));
$common = array_merge(
    [$inc . '/content.php', $inc . '/bootstrap.php', $inc . '/layout/head.php', $inc . '/layout/foot.php'],
    glob($inc . '/lang/*.php') ?: [],
    glob($inc . '/parts/*.php') ?: []
);

// [Pfad ohne Sprachpräfix, Sprachen, Vorlage]
$pages = [['/', array_keys(LANGS), 'index.php']];
foreach ($C_DE['audiences'] as $au) $pages[] = ['/' . $au['slug'], array_keys(LANGS), 'zielgruppe.php'];
foreach ($C_DE['studios'] as $st)   $pages[] = ['/' . $st['slug'], array_keys(LANGS), 'studio.php'];
foreach (landing_pages() as $slug => $langs) $pages[] = ['/' . $slug, $langs, 'anlass.php'];
$pages[] = ['/fragen', array_keys(LANGS), 'fragen.php'];
$pages[] = ['/buchen', array_keys(LANGS), 'buchen.php'];
foreach (['impressum', 'datenschutz', 'agb'] as $p) $pages[] = ['/' . $p, ['de'], $p . '.php'];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as [$path, $langs, $tpl]):
    $lastmod = date('Y-m-d', $mtime(array_merge($common, [__DIR__ . '/' . $tpl])));
    foreach ($langs as $code): ?>
  <url>
    <loc><?= e(SITE_URL . lang_url($code, $path)) ?></loc>
    <lastmod><?= $lastmod ?></lastmod>
<?php if (count($langs) > 1): foreach ($langs as $alt): ?>
    <xhtml:link rel="alternate" hreflang="<?= e($alt) ?>" href="<?= e(SITE_URL . lang_url($alt, $path)) ?>"/>
<?php endforeach; ?>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= e(SITE_URL . $path) ?>"/>
<?php endif; ?>
  </url>
<?php endforeach; endforeach; ?>
</urlset>
