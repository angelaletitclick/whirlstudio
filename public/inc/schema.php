<?php
/**
 * Strukturierte Daten (schema.org, JSON-LD) für jede Seite. Wird von layout/head.php ausgegeben.
 * SEO-Fahrplan 12/2026, Schritt 6. Nur Fakten aus content.php, nichts erfinden.
 *
 * Bewusst NICHT enthalten:
 * - aggregateRating: Google wertet Bewertungen, die ein Unternehmen über sich selbst auszeichnet, nicht
 *   (Richtlinie „self-serving reviews“) und kann das als Spam einstufen. Die Booking-Note steht sichtbar auf der Seite.
 * - telephone: keine Telefonnummer auf der Website (Nutzer 23.11.2026).
 * - geo: erst, wenn $C['address']['geo'] bestätigt ist.
 * FAQPage steht in parts/faq.php (nur auf Seiten mit FAQ).
 *
 * $meta: path, title, description, crumb? (Name der Seite in der Brotkrumen-Navigation; leer = keine), about? (@id)
 */

/** Absolute Bild-URL (größte Fassung) aus dem Manifest */
function schema_img(string $name): ?string
{
    global $IMG;
    if (!isset($IMG[$name])) return null;
    $set = $IMG[$name];
    return SITE_URL . '/img/' . end($set)[2];
}

/** Ausstattung als LocationFeatureSpecification. $items = [[Name, Detail], …] */
function schema_features(array $items): array
{
    return array_map(fn($f) => array_filter([
        '@type' => 'LocationFeatureSpecification',
        'name' => trim($f[0] . ($f[1] !== '' ? ': ' . $f[1] : '')),
        'value' => true,
    ], fn($v) => $v !== ''), $items);
}

/** FAQPage als fertiger <script>-Block. $items = [['q' => …, 'a' => …], …]. Höchstens einmal pro Seite ausgeben. */
function faq_schema(array $items): string
{
    if (!$items) return '';
    return '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org', '@type' => 'FAQPage',
        'mainEntity' => array_values(array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $items)),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
}

function schema_graph(array $meta): array
{
    global $C, $LANG;
    $home = SITE_URL . url('/');
    $bizId = SITE_URL . '/#business';
    $a = $C['address'];

    $address = [
        '@type' => 'PostalAddress',
        'streetAddress' => $a['street'],
        'postalCode' => $a['zip'],
        'addressLocality' => $a['city'],
        'addressRegion' => $a['city'],
        'addressCountry' => 'DE',
    ];

    // --- Die beiden Studios als Unterkünfte im Unternehmen ---
    $apartments = [];
    foreach ($C['studios'] as $slug => $s) {
        $images = array_values(array_filter(array_merge(
            [schema_img($s['hero'])],
            array_map(fn($g) => schema_img($g[0]), array_slice($s['gallery'], 0, 6))
        )));
        $apartments[] = array_filter([
            '@type' => 'Apartment',
            '@id' => SITE_URL . '/' . $slug . '#apartment',
            'name' => t('studio') . ' ' . $s['name'],
            'url' => SITE_URL . url('/' . $slug),
            'description' => t('studio_desc', ['name' => $s['name'], 'tagline' => $s['tagline'], 'size' => $s['size'], 'price' => eur($C['prices']['from'])]),
            'image' => array_values(array_unique($images)),
            'address' => $address,
            'floorSize' => !empty($s['size_min_m2']) ? ['@type' => 'QuantitativeValue', 'minValue' => $s['size_min_m2'], 'unitCode' => 'MTK'] : null,
            'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => $C['capacity']['max']],
            'amenityFeature' => schema_features(array_merge($s['features'], $C['features_all'])),
            'petsAllowed' => false,
            'containedInPlace' => ['@id' => $bizId],
            'sameAs' => $s['listings'] ?? null,
        ], fn($v) => $v !== null && $v !== []);
    }

    // --- Angebote: die Preiskarten aller Gruppen (2 Personen / bis zu 8 Personen) ---
    $offers = [];
    foreach ($C['prices']['groups'] as $g) foreach ($g['cards'] as $p) $offers[] = [
        '@type' => 'Offer',
        'name' => $g['title'] . ', ' . $p['tag'] . ': ' . $p['label'],
        'description' => $p['days'] . ', ' . $C['prices']['note'],
        'price' => $p['amount'],
        'priceCurrency' => 'EUR',
        'url' => SITE_URL . url('/buchen'),
    ];

    $business = array_filter([
        '@type' => 'LodgingBusiness',
        '@id' => $bizId,
        'name' => $C['brand_full'],
        'alternateName' => $C['brand'],
        'url' => $home,
        'description' => t('home_desc', ['capacity' => $C['capacity']['label'], 'price' => eur($C['prices']['from']), 'checkin' => $C['times']['checkin']]),
        'email' => $C['contact']['email'],
        'address' => $address,
        'geo' => !empty($a['geo']) ? ['@type' => 'GeoCoordinates', 'latitude' => $a['geo']['lat'], 'longitude' => $a['geo']['lng']] : null,
        'hasMap' => $a['maps'],
        'image' => array_values(array_filter([schema_img($C['hero']['image']), schema_img($C['studios']['pretty']['hero']), schema_img($C['studios']['vibe']['hero'])])),
        'checkinTime' => $C['times']['checkin_from'],
        'checkoutTime' => $C['times']['checkout_until'],
        'priceRange' => t('price_range', ['price' => eur($C['prices']['from'])]),
        'currenciesAccepted' => 'EUR',
        'petsAllowed' => false,
        'amenityFeature' => schema_features($C['features_all']),
        'containsPlace' => array_map(fn($ap) => ['@id' => $ap['@id']], $apartments),
        'makesOffer' => $offers,
        'sameAs' => array_values(array_filter([$C['reels']['profile'] ?? null])),
    ], fn($v) => $v !== null && $v !== []);

    $website = [
        '@type' => 'WebSite',
        '@id' => SITE_URL . '/#website',
        'url' => $home,
        'name' => $C['brand_full'],
        'inLanguage' => $LANG,
        'publisher' => ['@id' => $bizId],
    ];

    // --- Die aktuelle Seite ---
    $canonical = SITE_URL . url($meta['path'] ?? '/');
    $page = array_filter([
        '@type' => 'WebPage',
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => $meta['title'] ?? null,
        'description' => $meta['description'] ?? null,
        'inLanguage' => $LANG,
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
        'about' => ['@id' => $meta['about'] ?? $bizId],
        'breadcrumb' => !empty($meta['crumb']) ? ['@id' => $canonical . '#breadcrumb'] : null,
    ], fn($v) => $v !== null);

    $graph = [$website, $business, ...$apartments, $page];

    if (!empty($meta['crumb'])) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => t('nav_home'), 'item' => $home],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $meta['crumb'], 'item' => $canonical],
            ],
        ];
    }

    return ['@context' => 'https://schema.org', '@graph' => $graph];
}
