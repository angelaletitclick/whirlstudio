<?php
/**
 * EINZIGE Quelle für Texte, Preise, Zeiten, Kontakt, FAQ, Studios.
 * Herkunft: whirlstudio.de (Stand 11/2026), jb-wellness-suite.de (Ausstattung), Booking.com (Bewertung),
 * Kundenfeedback 05.11.2026 (bis 8 Personen, am 18.11.2026 korrigiert auf 6, Zielgruppen, Deko, keine Getränkepauschale, kein Zeitdruck).
 * TODO-Kommentare = vom Kunden zu bestätigen. Nichts erfinden.
 */

return [
    'brand' => 'WhirlStudio',
    // Exakter Firmenname überall im Netz (SEO-Fahrplan 12/2026, „Entity Pack“): so in Profilen und strukturierten Daten
    'brand_full' => 'WhirlStudio Hamburg',
    'claim' => 'Private Spa · Hamburg',
    // Text aller Buchungs-Buttons (Header, Hero, Preise, Abschluss, mobile Leiste, Menü, Footer). Überall gleich.
    'book_label' => 'Termin buchen',

    'contact' => [
        // Keine Telefonnummer auf der Website (Nutzer 23.11.2026). Kontakt nur per E-Mail.
        'email'         => 'tim.beuermann@gmx.de', // Nutzer 23.11.2026
        // WhatsApp-Kontakt wieder rein (Nutzer 25.11.2026). Nummer wird nicht angezeigt, nur als wa.me-Link.
        // TODO Nutzer/Kunde: Nummer bestätigen. Übernommen von der früheren Telefonnummer 0170 93 18 982.
        'whatsapp'      => '491709318982',
    ],

    'address' => [
        'street' => 'Mühlendamm 47',
        'zip'    => '22087',
        'city'   => 'Hamburg',
        'district' => 'Hohenfelde',
        'note'   => 'Beide Studios im Souterrain',
        'nearby' => 'Beide Studios sind im Souterrain. Restaurants, Cafés, Kiosk, Bäcker und das Szeneviertel „Lange Reihe“ sowie die Außenalster sind fußläufig erreichbar.',
        // Statischer Kartenausschnitt (OpenStreetMap-Kacheln, lokal gespeichert, kein externer Dienst). Kundenwunsch 24.11.2026
        'transit' => 'U1 Lübecker Straße oder U3 Uhlandstraße, jeweils ca. 5 Minuten zu Fuß.', // Kundenfeedback 24.11.2026
        'parking' => 'Keine eigenen Parkplätze am Haus. Kostenpflichtige öffentliche Parkplätze direkt an der Straße.',
        'map'     => 'studios-karte',
        'map_alt' => 'Kartenausschnitt Hamburg: WhirlStudio am Mühlendamm 47 zwischen Außenalster, Lange Reihe und den U-Bahn-Stationen Uhlandstraße und Lübecker Straße',
        'map_credit' => '© OpenStreetMap-Mitwirkende',
        'map_credit_url' => 'https://www.openstreetmap.org/copyright',
        'maps'   =>'https://www.google.com/maps/search/?api=1&query=M%C3%BChlendamm+47%2C+22087+Hamburg',
        // Koordinaten für die strukturierten Daten (SEO-Fahrplan 12/2026). Werte aus main (vorher fest in layout/head.php, 10.12.2026).
        'geo'    => ['lat' => 53.5628, 'lng' => 10.0245],
    ],

    'times' => [
        'checkin'  => '17–22 Uhr',
        'checkout' => 'bis 10 Uhr',
        // Kurzform für den Zeitstempel im Design „fotoautomat“ (Check-in ab 17, Check-out bis 10)
        'stamp'    => '17:00 → 10:00',
        // Maschinenlesbar für die strukturierten Daten (vorher fest in layout/head.php)
        'checkin_from'   => '17:00',
        'checkin_until'  => '22:00',
        'checkout_until' => '10:00',
    ],

    // Kundenfeedback 24.11.2026 (handschriftlich, Seite 1–4): bis zu 8 Personen für beide Studios, Aufpreis „ab der 5. Person“ entfällt.
    'capacity' => [
        'max'   => 8,
        'label' => 'bis zu 8 Personen',
    ],

    // Von Artur am 07.12.2026 in Smoobu geprüft: 339 € / 878 € für 2 Personen, PRETTY und VIBE gleich.
    // Kundenfeedback 24.11.2026: 2 Personen 339 € (unter der Woche) / 878 € (Wochenende Fr–So),
    // 8 Personen 699 € (unter der Woche) / 1.598 € (Wochenende Fr–So). Vorher 289 € / 778 €.
    // TODO Kunde: Gilt der 8-Personen-Preis schon ab der 3. Person? Bis dahin heißt die Stufe „bis zu 8 Personen“.
    'prices' => [
        'from' => 339,
        'from_group' => 699, // „Neues Textfeld“ Startseite: ab 699 € pro Nacht für max. 8 Personen
        'note' => 'inkl. 7 % MwSt. und HH-Touristensteuer',
        'groups' => [
            ['title' => 'Für 2 Personen', 'cards' => [
                ['amount' => 339, 'label' => 'für 1 Übernachtung', 'days' => 'So–Mo, Mo–Di, Di–Mi, Mi–Do oder Do–Fr', 'tag' => 'Unter der Woche'],
                ['amount' => 878, 'label' => 'für 2 Übernachtungen', 'days' => 'Fr–So', 'tag' => 'Wochenende'],
            ]],
            ['title' => 'Für bis zu 8 Personen', 'cards' => [
                ['amount' => 699, 'label' => 'für 1 Übernachtung', 'days' => 'So–Mo, Mo–Di, Di–Mi, Mi–Do oder Do–Fr', 'tag' => 'Unter der Woche'],
                ['amount' => 1598, 'label' => 'für 2 Übernachtungen', 'days' => 'Fr–So', 'tag' => 'Wochenende'],
            ]],
        ],
    ],

    'smoobu' => [
        'script' => 'https://login.smoobu.com/js/Settings/BookingToolIframe.js',
        'base'   => 'https://login.smoobu.com',
        'all'    => 'https://login.smoobu.com/de/booking-tool/iframe/1116243',
        // Direkter Buchungslink für den Fallback-Button (von Artur auf dem Server gesetzt, übernommen 25.11.2026)
        'link'   => 'https://booking.smoobu.com/9A1116243',
        // TODO: Einzel-Codes je Studio aus dem Smoobu-Konto. Bis dahin der Kalender für alle Unterkünfte.
        'pretty' => null,
        'vibe'   => null,
    ],

    'tracking' => [
        'meta_pixel_id' => '1159790469712035', // Datensatz „WhirlStudio Website“ (Business-Portfolio Whirlstudio.Hamburg), angelegt 05.11.2026. Leer = Pixel lädt nicht.
        'gtm_id' => 'GTM-NHTRJHM5', // GTM-Container (14.12.2026). Vorher stand hier versehentlich GTM-ML8SZKDH, das ist die ID des Google-Tags im Container (mit AW-18613617232). Lädt nur nach Einwilligung. Leer = GTM lädt nicht.
    ],

    // Instagram-Reels über dem Footer auf jeder Seite (Nutzer 23.11.2026). Laden nur mit Einwilligung oder per Klick.
    // Links vom Nutzer 23.11.2026. Leer = Abschnitt wird nicht angezeigt.
    'reels' => [
        'title'   => 'WhirlStudio auf Instagram',
        'profile' => 'https://www.instagram.com/whirlstudio.hamburg/',
        'items'   => [
            'https://www.instagram.com/p/Df7lemPjhh_/',
            'https://www.instagram.com/reel/DbgHZLDAtRh/',
            'https://www.instagram.com/reel/DbYSQF2gaJi/',
            'https://www.instagram.com/reel/Df-KcJAnANa/',
        ],
    ],

    // Trust-Element im Footer: verweist auf die Booking.com-Bewertung von PRETTY (studios.pretty.review)
    // Credits (Nutzer 03.12.2026): In Bildunterschriften nur der Handle als Text, verlinkt (neuer Tab) im Footer unter „Instagram“.
    // 'images' = Bildnamen aus images.php. @juliawondershow ist die Person auf den Party-Fotos (Nutzer 03.12.2026).
    'credits' => [
        'juliawondershow' => [
            'name'   => '@juliawondershow',
            'url'    => 'https://www.instagram.com/juliawondershow/',
            'images' => ['hero-party', 'hero-party-m', 'party-thron'],
        ],
    ],

    // Gästebewertungen (Nutzer 03.12.2026). Nur echte Bewertungen mit Quelle eintragen, wörtlich, nichts erfinden.
    // Eintrag: ['text' => '…', 'name' => 'Vorname', 'source' => 'Booking.com', 'date' => 'MM/JJJJ', 'studio' => 'PRETTY'|'VIBE'|'', 'url' => ''].
    // Übersetzungen in inc/lang/*.php (nur text + translated, gleiche Reihenfolge), mit Hinweis „Übersetzt aus dem Deutschen“. Leer = Abschnitt wird nicht angezeigt.
    // Quelle (Nutzer 03.12.2026, abgerufen 03.12.2026): Booking PRETTY, Airbnb PRETTY (…1338641255378233219), Airbnb VIBE (…1338914819935334675).
    // Nur gute Bewertungen ohne Kritik (Nutzer 03.12.2026), nur vollständige Texte, wörtlich (auch Tippfehler). Gekürzte Booking-Auszüge („…“) und Texte ohne Volltext wurden weggelassen.
    // Booking zeigt kein Datum zu den Auszügen, daher leer. Keine Sterne (Nutzer 03.12.2026). Airbnb „vor 1 Woche“/„vor 3 Tagen“ (Stand 03.12.2026) = 11/2026.
    'guest_reviews' => [
        ['text' => 'Wir haben uns bei Tim und in der Unterkunft wirklich sehr wohlgefühlt und absolut nichts zu meckern. Auch die spontane Verlängerung war überhaupt kein Problem, was wir sehr zu schätzen wissen. Wir kommen auf jeden Fall wieder und können die Unterkunft nur weiterempfehlen! 😊',
         'name' => 'Julia', 'source' => 'Airbnb', 'date' => '11/2026', 'studio' => 'VIBE', 'url' => 'https://www.airbnb.de/rooms/1338914819935334675'],
        ['text' => 'Sehr große Wohnung, Top eingerichtet, Modern ausgestattet, wir durften auf Anfrage früher anreisen Super angenehm im Whirlpool, Privatsphäre.',
         'name' => 'Jennifer', 'source' => 'Booking.com', 'date' => '', 'studio' => 'PRETTY', 'url' => 'https://www.booking.com/hotel/de/studio-pretty-hamburg.de.html'],
        ['text' => 'Top Unterkunft, Dankeschön',
         'name' => 'Robert', 'source' => 'Airbnb', 'date' => '11/2026', 'studio' => 'VIBE', 'url' => 'https://www.airbnb.de/rooms/1338914819935334675'],
        ['text' => 'Der Whirlpool war natürlich das Highlight. Einrichtung war auch sehr chic.',
         'name' => 'Leo', 'source' => 'Booking.com', 'date' => '', 'studio' => 'PRETTY', 'url' => 'https://www.booking.com/hotel/de/studio-pretty-hamburg.de.html'],
        ['text' => 'Eine tolle Unterkunft, die seines gleichen sucht.',
         'name' => 'Sven', 'source' => 'Airbnb', 'date' => '10/2025', 'studio' => 'PRETTY', 'url' => 'https://www.airbnb.de/rooms/1338641255378233219'],
        ['text' => 'Tim ist ein super Gastgeber, wenn es Probleme gab wurden sie super gelöst und man konnte ihn immer erreichen. wir kommen wieder definitiv',
         'name' => 'Fabian Christoph', 'source' => 'Airbnb', 'date' => '07/2025', 'studio' => 'VIBE', 'url' => 'https://www.airbnb.de/rooms/1338914819935334675'],
    ],

    // Kooperationen / Partner-Links (Nutzer 03.12.2026). Eintrag: ['name' => '…', 'url' => 'https://…', 'text' => 'kurze Beschreibung'].
    // Erscheinen im Footer unter „Partner“, öffnen in neuem Tab. Leer = Spalte wird nicht angezeigt.
    // Stand 03.12.2026 (Nutzer): LIC Media zuerst, dann @juliawondershow. Weitere Partner hier ergänzen.
    'partners' => [
        ['name' => 'LIC Media', 'url' => 'https://licmedia.de/', 'text' => ''], // Nutzer 03.12.2026
        ['name' => '@juliawondershow', 'url' => 'https://www.instagram.com/juliawondershow/', 'text' => ''],
    ],

    'trust' => [
        'title' => 'Auch auf Booking.com',
        'title_airbnb' => 'Auch auf Airbnb',
    ],

    // Hero-Fakten (Start- und Zielgruppenseiten): die drei Unterschiede zu Private Spas im Stundentakt.
    // Fakten aus perks/facts/studios. TODO: Kunde gibt Formulierung frei.
    'hero_facts' => ['Die ganze Nacht, Check-out bis 10 Uhr', 'Über 100 m² nur für euch', 'Eigene Getränke & Deko erlaubt'],

    'hero' => [
        'eyebrow' => 'Private Spa · Hamburg',
        // Titelbild der Startseite: LIC08659 (Nutzer 23.11.2026), vorher hero-party (Person im Whirlpool)
        // Titelbild seit 25.11.2026: Drag-Künstlerin im sprudelnden Whirlpool mit Funkenfontänen (Nutzer). Davor kurz hero-funken, hero-kuss, hero-drag, davor hero-ballons (LIC08659)
        'image'   => 'hero-sprudel',
        'image_m' => 'hero-sprudel-m', // Hochformat-Ausschnitt fürs Handy
        'image_alt' => 'Drag-Künstlerin mit pink-blauer Perücke steht im sprudelnden, beleuchteten Whirlpool, umgeben von Funkenfontänen, vielen Ballons, Kerzen und Champagner',
        'title'   => 'Studios mit Whirlpool in Hamburg',
        'script'  => 'Zeit für euch',
        // Vom Kunden/Agentur geliefert 11.11.2026
        'lead'    => 'Für romantische Auszeiten zu zweit, unvergessliche Mädelsabende und gemeinsame Momente mit Freunden – mit privatem Whirlpool und Übernachtung.',
        // Kurzfassung fürs Handy (Hero-Untertitel max. 2 Zeilen, Nutzer 18.11.2026), aus dem Text oben gekürzt
        'lead_short' => 'Zu zweit, Mädelsabend oder mit Freunden: privater Whirlpool & Übernachtung.',
    ],

    'intro' => [
        'eyebrow' => 'Noch kein Geschenk?',
        'title'   => 'Euer privates Spa – mitten in Hamburg',
        // Absätze vom Kunden/Agentur geliefert 11.11.2026
        'paras'   => [
            'Erlebt eine besondere Auszeit mitten in Hamburg – ob für eine Nacht oder einen längeren Aufenthalt. Mit den beiden liebevoll ausgestatteten Apartments PRETTY und VIBE erwartet euch euer ganz persönlicher Rückzugsort mit eigenem Whirlpool.',
            'Ob als Geburtstagsüberraschung, zum Jahrestag, für einen romantischen Antrag oder einen unvergesslichen Mädelsabend – hier findet ihr den perfekten Ort für besondere Momente und entspannte Stunden fernab vom Alltag.',
        ],
    ],

    // Zielgruppen: Abschnitte auf der Startseite + Unterseiten /paare und /gruppen.
    // TODO: Kunde gibt Texte frei. Fakten stammen aus Ausstattung, FAQ und Feedback.
    'audiences' => [
        'paare' => [
            'slug'    => 'paare',
            'nav'     => 'Für Pärchen',
            'eyebrow' => 'Für Pärchen',
            'title'   => 'Zeit zu zweit – mit eigenem Whirlpool',
            'lead'    => 'Überrascht euren Lieblingsmenschen: ein romantisches Refugium für Zweisamkeit und Entspannung, mitten in Hamburg.',
            'hero_lead_short' => 'Ein romantisches Refugium für Zweisamkeit und Entspannung, mitten in Hamburg.', // Handy-Kurzfassung, Nutzer 18.11.2026
            // Bild aus „Whirlstudio Fotos 2“ Nr. 169 (Nutzer 18.11.2026)
            // Bilder von Artur (direkt auf den Server geladen, am 25.11.2026 ins Repo übernommen)
            'image'   => 'paare-silhouette',
            'image_alt' => 'Pärchen-Silhouette stößt im beleuchteten Whirlpool an, umgeben von Herzballons, Kerzen und Kaminfeuer',
            'why_image' => 'paare-geburtstag',
            'why_image_alt' => 'Pärchen-Silhouetten: Sie bringt eine Torte mit Wunderkerze, er jubelt – vor dem Whirlpool, umgeben von Ballons und Kerzen',
            // Titelbild /paare (Nutzer 18.11.2026)
            'hero'    => 'paare-hero',
            'hero_m'  => 'paare-hero-m', // Hochformat-Ausschnitt fürs Handy
            'hero_alt' => 'Romantisch dekorierter Whirlpool mit Herzballons, Kerzen und Sekt',
            'occasions' => ['Geburtstag', 'Jahrestag', 'Kinderauszeit', 'Antrag'],
            // „Warum WhirlStudio“ auf /paare: die Liste 'auszeit', diese Punkte zuerst (groß)
            'first'   => ['Entspannt übernachten', 'Euer privater Rückzugsort', 'Euer eigener Whirlpool', 'Dekoration nach euren Wünschen'],
            'landing' => 'jahrestag',
            'faq'     => ['ankunft', 'inklusive', 'fruehstueck', 'storno'],
        ],
        'gruppen' => [
            'slug'    => 'gruppen',
            'nav'     => 'Mädelsabend & Gruppen',
            'eyebrow' => 'Mädelsabend & Gruppen',
            'title'   => 'Mädelsabend im eigenen Private Spa',
            'lead'    => 'Mit bis zu 8 Personen: Whirlpool, XXL-Couch, große TVs und eine eigene Küche – und niemand sonst.',
            // Nur für den Hero von /gruppen (Startseite nutzt weiter 'lead'). Vom Kunden/Agentur geliefert 11.11.2026
            'hero_lead' => 'Whirlpool, XXL-Couch, große TVs und eine eigene Küche. Alles für einen unvergesslichen Abend mit bis zu 8 Personen.',
            'hero_lead_short' => 'Whirlpool, XXL-Couch, große TVs und eigene Küche – für bis zu 8 Personen.', // Handy-Kurzfassung, Nutzer 18.11.2026
            // Mädelsabend-Motiv mit Silhouetten (Nutzer 18.11.2026): Abschnitt Startseite, „Warum WhirlStudio“ und Abschluss auf /gruppen
            'image'   => 'maedelsabend',
            'image_alt' => 'Wohnzimmer mit Ballons, Kerzen und Sekt – vier Frauen-Silhouetten feiern auf der Couch',
            // Von Artur (Server), übernommen 25.11.2026: Bild bei „Warum WhirlStudio“ auf /gruppen
            'why_image' => 'gruppen-whirlpool',
            'why_image_alt' => 'Vier Frauen-Silhouetten stoßen im beleuchteten Whirlpool mit Sekt an, umgeben von Herzballons, Kerzen und Kaminfeuer',
            // Titelbild /gruppen: „Whirlstudio Fotos 2“ Nr. 86 (Nutzer 18.11.2026 wieder zurück)
            'hero'    => 'gruppen-hero',
            'hero_m'  => 'gruppen-hero-m', // Hochformat-Ausschnitt fürs Handy
            // Fotoreihe unter „Warum WhirlStudio“ (Nutzer 23.11.2026): „Hero Startseite“, LIC08585, LIC09024, LIC08726
            'strip'   => [
                ['hero-party', 'Party im Whirlpool', 'VIBE'],
                ['party-thron', 'Party-Abend', ''],
                ['vibe-pool-kerze', 'Whirlpool', 'VIBE'],
                ['pretty-wohnzimmer-party', 'Wohnzimmer', 'PRETTY'],
            ],
            'hero_alt' => 'Beleuchteter Whirlpool mit Ballons, Lichterketten und Kerzen',
            // „Junggesellinnenabschied“ seit 12.11.2026 aufgenommen (Freigabe durch die Agentur). Hausregel „keine Partylocation“ gilt weiter.
            'occasions' => ['Mädelsabend', 'Junggesellinnenabschied', 'Geburtstag', 'Freundinnen-Wochenende'],
            // „Warum WhirlStudio“ auf /gruppen: die Liste 'auszeit', diese Punkte zuerst (groß)
            'first'   => ['Platz für bis zu 8 Personen', 'Getränke nach eurem Geschmack', 'Dekoration nach euren Wünschen', 'Entspannt übernachten'],
            'landing' => 'maedelsabend',
            'faq'     => ['personen', 'party', 'inklusive', 'ankunft'],
        ],
    ],

    // Vom Kunden/Agentur geliefert 11.11.2026 (zwei Absätze, auf der Seite als ein Absatz unter der Überschrift)
    'studios_intro' => [
        'eyebrow' => 'PRETTY & VIBE',
        'title'   => 'Zwei Apartments, zwei besondere Erlebnisse',
        'text'    => 'Jedes Apartment hat seinen eigenen Charakter und Charme. Ihr habt die Wahl zwischen PRETTY und VIBE – beide bieten euch auf über 100 m² viel Raum zum Wohlfühlen und Entspannen. Freut euch auf euer eigenes Wellness-Erlebnis mit privatem Whirlpool und genießt eine Auszeit ganz nach euren Vorstellungen.',
    ],

    // Bilder: Dateinummern aus Downloads/Whirl Studio/Fotos → public/img/ws-XX-*.webp
    // gallery: [Bild, Alt-Text, Bildunterschrift (Raum)]
    'studios' => [
        'pretty' => [
            'slug'    => 'pretty',
            'name'    => 'PRETTY',
            'tagline' => '… für alle, die es klassisch mögen',
            'size'    => 'über 100 m²', // TODO: Portale nennen 100 m²
            'size_min_m2' => 100, // Zahl zu 'size' für die strukturierten Daten
            'pool'    => 'Riesiger Whirlpool für 6 Personen', // Kundenfeedback 24.11.2026 (Hero-Fakt Studioseite)
            // Titelbild PRETTY: „Whirlstudio Fotos 2“ Nr. 19 (Nutzer 18.11.2026), vorher pretty-3 / pretty-1
            'hero'    => 'pretty-titel',
            'hero_m'  => 'pretty-titel-m', // Hochformat-Ausschnitt fürs Handy
            'card'    => 'pretty-pool-deko', // vorher pretty-1 (unscharf)
            // Neu zusammengestellt 23.11.2026 (Nutzer: mehr und bessere Fotos; pretty-1 raus, weil unscharf).
            // 03.12.2026: erstes Bild (= Titelbild) ans Ende verschoben, weil die Fotoreihe jetzt direkt unter dem Titelbild steht (Nutzer). Gilt auch für VIBE.
            // Shooting „LIC…“ in voller Auflösung, dazu Tageslicht-Fotos pretty-2/-4 (alte Website) und ws-45/ws-60.
            // TODO Kunde: bestätigen, dass Massageliege, Bad (ws-45), Küche (ws-60) und Flur zu PRETTY gehören.
            'gallery' => [
                // Nutzer 23.11.2026: Bild 2, 4 und 11 ersetzt durch LIC08634, LIC08726 und „Whirlstudio (49)“
                ['pretty-pool-kerze', 'Whirlpool mit blauer Beleuchtung, Kerze und Herzballons im Studio PRETTY', 'Whirlpool'],
                ['pretty-2', 'Großer Whirlpool mit blauer Beleuchtung im Studio PRETTY', 'Whirlpool'],
                ['pretty-wohnzimmer-party', 'Wohnzimmer mit Couch, Kerzen und Ballons an der Decke im Studio PRETTY', 'Wohnzimmer'],
                ['pretty-4', 'Wohnbereich mit dunkler Couch und Whirlpool im Studio PRETTY', 'Wohnzimmer'],
                ['pretty-esszimmer', 'Esszimmer mit weißen Stühlen, Kronleuchter und Spiegeln', 'Esszimmer'],
                ['pretty-schlafzimmer', 'Schlafzimmer mit Boxspringbett, Sessel und Herz aus Rosenblättern', 'Schlafzimmer'],
                ['pretty-schlafzimmer-tv', 'Boxspringbett mit Rosenblättern und großem TV', 'Schlafzimmer'],
                ['pretty-massage', 'Raum mit Massageliege, Handtuch-Schwänen und Rosenblättern', 'Massageliege'],
                ['ws-45', 'Duschbad mit Glasdusche und beleuchtetem Spiegel', 'Duschbad'],
                ['ws-49', 'Zimmer mit Orchideen, Spiegel und Schreibtisch am Fenster', 'Zimmer'],
                ['pretty-flur', 'Flur mit Kerzen, Lampen und Ballons', 'Flur'],
                ['pretty-titel', 'Whirlpool im Studio PRETTY mit Ballons, Kerzen und Spiegelwand', 'Whirlpool'],
            ],
            // [Raum, Detail]
            'features' => [
                ['Wohnzimmer', 'XXL-Couch und 65″ TV'],
                ['Whirlpool', 'riesig, für 6 Personen, mit 75″ TV – keine Wanne, ein richtiger Whirlpool'], // Kundenfeedback 24.11.2026
                ['Schlafzimmer', 'Boxspringbett und 65″ TV'],
                ['Küche', 'mit Ofen & Herd'],
                ['Esszimmer', 'großer Esstisch'],
                ['Duschbad & WC', ''],
                ['Licht', 'individuelle LED-Beleuchtung, 40 LED-Kerzen'],
                ['WLAN', ''],
            ],
            'review' => ['score' => '9,6', 'label' => 'Exceptional', 'count' => 12, 'source' => 'Booking.com', 'url' => 'https://www.booking.com/hotel/de/studio-pretty-hamburg.de.html', 'date' => '03.12.2026'],
            // Einträge auf Portalen (strukturierte Daten „sameAs“, SEO-Fahrplan 12/2026). URLs aus review/guest_reviews.
            // TODO Kunde: Expedia, Trip.com und Google-Unternehmensprofil ergänzen, sobald die Namen angeglichen sind.
            'listings' => [
                'https://www.booking.com/hotel/de/studio-pretty-hamburg.de.html',
                'https://www.airbnb.de/rooms/1338641255378233219',
            ],
        ],
        'vibe' => [
            'slug'    => 'vibe',
            'name'    => 'VIBE',
            'tagline' => '… für alle, die es anders mögen',
            'size'    => 'über 100 m²', // TODO: Portale nennen 110 m²
            'size_min_m2' => 100, // Zahl zu 'size' für die strukturierten Daten
            'pool'    => 'Riesiger Whirlpool für 6 Personen', // Kundenfeedback 24.11.2026 (Hero-Fakt Studioseite)
            // Titelbild und Galerie erweitert 23.11.2026 (Shooting „LIC…“), vorher Titel ws-13 / ws-07
            'hero'    => 'vibe-pool-deko',
            'hero_m'  => 'vibe-pool-deko-m',
            'card'    => 'vibe-karte', // Studio-Karte Startseite: LIC09014 (Nutzer 23.11.2026), vorher ws-15
            'gallery' => [
                ['ws-13', 'Whirlpool mit blauer Beleuchtung im Studio VIBE', 'Whirlpool'],
                // Nutzer 23.11.2026: Bild 3 und 9 ersetzt durch „Whirlstudio (10)“ und LIC08619, dazu „Whirlstudio (3)“ beim Flur
                ['ws-10', 'Nahaufnahme der Whirlpool-Düsen mit Nackenkissen und blauem Licht', 'Whirlpool'],
                ['ws-15', 'Whirlpool mit Stufen in einem Raum mit Spiegelwand', 'Whirlpool'],
                ['ws-17', 'Wohnbereich mit weißer XXL-Couch, Hängesessel und Whirlpool', 'Wohnzimmer'],
                ['ws-04', 'Hängesessel und Couch vor grauer Wand', 'Wohnzimmer'],
                ['ws-20', 'Wohnzimmer mit Ecksofa und Couchtisch', 'Wohnzimmer'],
                ['vibe-schlafzimmer-deko', 'Schlafzimmer mit Kronleuchter, Rosenblättern und Kamin-Bild auf dem TV', 'Schlafzimmer'],
                ['vibe-schlafzimmer-kerzen', 'Schlafzimmer mit Kronleuchter, Kerzen und Rosenblättern auf dem Bett', 'Schlafzimmer'],
                ['ws-35', 'Boxspringbett mit weißer Bettwäsche im Studio VIBE', 'Schlafzimmer'],
                ['ws-24', 'Schwarze Küche mit LED-Beleuchtung und Bartisch', 'Küche'],
                ['ws-39', 'Kaffeemaschine mit frischem Espresso', 'Küche'],
                ['ws-21', 'Duschbad mit Glasdusche und blauem Licht', 'Bad'],
                ['ws-29', 'Flur mit Pop-Art-Bild und Blick in die Räume', 'Flur'],
                ['ws-03', 'Flur mit Holzboden, Spiegeln und Pflanze', 'Flur'],
                ['vibe-pool-deko', 'Whirlpool mit Herzballon, Kerzen und Kamin-Bild auf dem TV im Studio VIBE', 'Whirlpool'],
            ],
            'features' => [
                ['Wohnzimmer', 'XXL-Couch und 65″ TV'],
                ['Whirlpool', 'riesig, für 6 Personen, mit 65″ TV – keine Wanne, ein richtiger Whirlpool'], // Kundenfeedback 24.11.2026
                ['Schlafzimmer', 'Boxspringbett und 65″ TV'],
                ['Küche', 'mit Herd (kein Ofen)'],
                ['Duschbad & WC', ''],
                ['Licht', 'individuelle LED-Beleuchtung, 40 LED-Kerzen'],
                ['WLAN', ''],
            ],
            // Airbnb statt Booking (Nutzer 15.12.2026): Stand 03.12.2026 Airbnb 5,0/5 aus 8 Bewertungen, „Gäste-Favorit“; Booking 6,5 aus 4.
            'review' => ['score' => '5,0', 'label' => 'Gäste-Favorit', 'count' => 8, 'source' => 'Airbnb', 'url' => 'https://www.airbnb.de/rooms/1338914819935334675', 'date' => '03.12.2026'],
            // TODO Kunde: Booking.com-, Expedia- und Trip.com-Adresse von VIBE ergänzen
            'listings' => [
                'https://www.airbnb.de/rooms/1338914819935334675',
            ],
        ],
    ],

    // Gilt für beide Studios, wird an die Ausstattung angehängt
    'features_all' => [
        ['Handtücher & Bettwäsche', 'alles da'],
        ['Kaffee & Tee', 'kostenfrei'],
    ],

    // „Alles für eure Auszeit“ (Startseite, Reihenfolge wie hier, die ersten drei groß) und „Warum WhirlStudio“ (/paare, /gruppen, sortiert nach audiences[...]['first']).
    // Vom Kunden/Agentur geliefert 11.11.2026. Die Studioseiten nutzen weiter 'perks'.
    'auszeit' => [
        'title' => 'Alles für eure Auszeit',
        'text'  => 'Ein Apartment ganz für euch allein – mit eigenem Whirlpool, viel Privatsphäre und allem, was ihr für eine entspannte Auszeit braucht.',
        'items' => [
            ['title' => 'Entspannt übernachten', 'text' => 'Kein Stundentakt und kein Zeitdruck. Genießt eure gemeinsame Auszeit über Nacht bis zum Check-out am nächsten Morgen.'],
            ['title' => 'Euer privater Rückzugsort', 'text' => 'Keine anderen Gäste, kein Hotelbetrieb – das gesamte Apartment gehört ganz euch.'],
            ['title' => 'Platz für bis zu 8 Personen', 'text' => 'Ob romantische Auszeit zu zweit, Mädelsabend oder gemeinsamer Kurztrip mit Freunden – hier ist Platz für eure Lieblingsmenschen.'],
            ['title' => 'Getränke nach eurem Geschmack', 'text' => 'Bringt eure Lieblingsgetränke einfach selbst mit. Ganz ohne Getränkepauschale oder zusätzliche Kosten.'],
            // „Riesiger Whirlpool für 6 Personen, keine Wanne, richtiger Whirlpool“: Kundenfeedback 24.11.2026
            ['title' => 'Euer eigener Whirlpool', 'text' => 'Ein riesiger Whirlpool für 6 Personen – keine Wanne, sondern ein richtiger Whirlpool. Wohltuendes Wasser bei ca. 37 °C, für jeden Aufenthalt frisch befüllt und hygienisch aufbereitet.'],
            ['title' => 'Stilvolle Details', 'text' => 'Liebevoll ausgewählte Dekoration und hochwertige Wohnaccessoires sorgen für ein besonderes Ambiente.'],
            ['title' => 'Dekoration nach euren Wünschen', 'text' => 'Ob romantische Rosen, festliche Ballons oder Girlanden – gestaltet den Raum ganz nach eurem Geschmack. Bitte haltet lediglich das Whirlpool-Wasser frei von Dekoration.'],
            ['title' => 'Voll ausgestattete Küche', 'text' => 'Gläser, Geschirr und Kaffeemaschine stehen bereit. Kaffee und Tee sind für euch inklusive.'],
            ['title' => 'Alles für eine angenehme Nacht', 'text' => 'Frische Handtücher und Bettwäsche liegen für euch bereit. Auch die reguläre Endreinigung ist bereits im Preis enthalten.'],
            // Neu laut Kundenfeedback 24.11.2026 (Text „z. B.“ vom Kunden, Details aus der Ausstattung)
            ['title' => 'Ambiente-Licht im ganzen Studio', 'text' => 'Individuelle LED-Beleuchtung und 40 LED-Kerzen sorgen für eine echte Wohlfühl-Atmosphäre.'],
            ['title' => 'Persönlicher Check-in', 'text' => 'Die Schlüsselübergabe erfolgt zwischen 17 und 22 Uhr persönlich vor Ort – inklusive einer kurzen Einweisung.'],
            // Kundenfeedback 24.11.2026: Titel ohne „Hohenfelde“, „in Alsternähe“; Text wörtlich vom Kunden
            ['title' => 'Mitten in Hamburg – in Alsternähe', 'text' => 'Ihr findet uns am Mühlendamm 47 im Stadtteil Hohenfelde. Restaurants, Cafés sowie die „Lange Reihe“ (Szeneviertel) und die Außenalster sind bequem zu Fuß erreichbar.'],
            ['title' => 'Anonym und diskret', 'text' => 'Separater Eingang im Souterrain zum jeweiligen Studio. Auf Wunsch auch ohne persönlichen Check-in. Keine Außenwerbung.'],
        ],
    ],

    // "Alles, was ihr für eure Auszeit braucht" – Kundenfeedback 05.11.2026
    'perks' => [
        ['title' => 'Platz für bis zu 8 Personen', 'text' => 'Ob romantische Auszeit zu zweit, Mädelsabend oder Kurztrip mit Freunden – hier könnt ihr eure gemeinsame Zeit genießen.'],
        // Texte Deko/Getränke vom Kunden/Agentur geliefert 11.11.2026.
        ['title' => 'Getränke ganz nach eurem Geschmack', 'text' => 'Bringt eure Lieblingsgetränke einfach selbst mit – ganz ohne Getränkepauschale oder zusätzliche Kosten.'],
        ['title' => 'Eine ganze Nacht für euch', 'text' => 'Keine stundenweise Buchung, kein Zeitdruck. Genießt euren Aufenthalt ganz entspannt bis zum Check-out am nächsten Morgen.'],
        ['title' => 'Mit Liebe zum Detail', 'text' => 'Sorgfältig ausgewählte Dekoration und hochwertige Markenaccessoires.'],
        ['title' => 'Eure Deko, euer Stil', 'text' => 'Von romantischen Rosen bis hin zu festlichen Ballons – dekoriert ganz nach euren Vorstellungen. Nur das Whirlpool-Wasser bleibt frei von Dekoration.'],
    ],

    'facts' => [
        ['title' => 'Eigener Whirlpool',  'text' => 'Ca. 37 °C, für jeden Gast desinfiziert und mit Frischwasser befüllt.'],
        ['title' => 'Nur für euch',       'text' => 'Ferienwohnung statt Hotel – kein Empfang, keine anderen Gäste. Buchbar für bis zu 8 Personen.'],
        ['title' => 'Check-in 17–22 Uhr', 'text' => 'Persönliche Schlüsselübergabe mit kurzer Einweisung vor Ort.'],
        ['title' => 'Voll ausgestattete Küche', 'text' => 'Gläser, Geschirr, Kaffeemaschine. Kaffee und Tee sind kostenfrei.'],
        ['title' => 'Handtücher & Bettwäsche', 'text' => 'Alles da. Die normale Endreinigung ist im Preis inbegriffen.'],
        ['title' => 'In Alsternähe', 'text' => 'Mühlendamm 47. Restaurants, Cafés, die Lange Reihe und die Außenalster sind fußläufig erreichbar.'],
    ],

    'steps' => [
        ['title' => 'Online buchen', 'text' => 'Wunschtermin und Studio im Kalender wählen und das Formular vollständig ausfüllen.'],
        ['title' => 'Bezahlen', 'text' => 'Nach der Buchung kommen Bestätigung und Rechnung per E-Mail. Barzahlung ist nicht möglich.'], // TODO: Zahlungsarten klären (PayPal/Rechnung vs. Überweisung)
        // Kundenfeedback 24.11.2026: Schritt 3 „per WhatsApp“. Keine Nummer auf der Website (Nutzer 23.11.2026); die Gäste bekommen sie mit der Buchung.
        // TODO Kunde: bestätigen, dass die WhatsApp-Nummer in der Buchungsbestätigung steht.
        ['title' => 'Ankunftszeit per WhatsApp', 'text' => 'Bitte teilt uns einen Tag vor Anreise eure geplante Ankunftszeit per WhatsApp mit.'],
        ['title' => 'Ankommen & genießen', 'text' => 'Schlüsselübergabe und Einweisung erfolgen vor Ort durch einen Mitarbeiter von WhirlStudio.'],
    ],

    // FAQ gekürzt und zusammengefasst (Nutzer 25.11.2026: „zu viele und zu lang“). Inhalte unverändert, nur knapper.
    // Getränke + Deko → 'mitbringen', Hunde + Alter → 'regeln', Parken + U-Bahn → 'anfahrt'. Lange Fassungen stehen in den AGB.
    // Kundenfeedback 24.11.2026: bis 8 Personen, Ankunft per WhatsApp, Feiern erlaubt (nicht laut), Parken, U-Bahn.
    'faq' => [
        'personen'    => ['q' => 'Für wie viele Personen?', 'a' => 'Bis zu 8 Personen. Es gibt Preise für 2 Personen und für bis zu 8 Personen.'],
        'inklusive'   => ['q' => 'Was ist im Preis inklusive?', 'a' => 'Whirlpool, Handtücher, Bettwäsche, Kaffee, Tee und die Endreinigung. Inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
        'zahlung'     => ['q' => 'Wie bezahle ich?', 'a' => 'Bestätigung und Rechnung kommen innerhalb von 24 Stunden per E-Mail. Barzahlung ist nicht möglich.'], // TODO: Zahlungsarten
        'storno'      => ['q' => 'Kann ich stornieren?', 'a' => 'Buchungen sind nicht kostenfrei stornierbar (AGB § 4).'],
        'ankunft'     => ['q' => 'Wie läuft die Ankunft?', 'a' => 'Check-in 17–22 Uhr, Check-out bis 10 Uhr. Eure Ankunftszeit schickt ihr uns einen Tag vorher per WhatsApp. Vor Ort zeigen alle Gäste ihren Ausweis, dann gibt es Schlüssel und kurze Einweisung – auf Wunsch auch ohne persönlichen Check-in.'],
        'anfahrt'     => ['q' => 'Wie kommen wir hin? Gibt es Parkplätze?', 'a' => 'U1 Lübecker Straße oder U3 Uhlandstraße, jeweils ca. 5 Minuten zu Fuß. Eigene Parkplätze gibt es nicht, aber kostenpflichtige öffentliche Parkplätze direkt an der Straße.'],
        'mitbringen'  => ['q' => 'Dürfen wir Getränke und Deko mitbringen?', 'a' => 'Ja, beides. Keine Getränkepauschale, Gläser und Geschirr sind da. Nur ins Whirlpool-Wasser bitte nichts geben – auch keine Rosenblätter.'],
        'party'       => ['q' => 'Dürfen wir feiern?', 'a' => 'Ja, feiern ist ausdrücklich erlaubt – nur bitte nicht laut. Ins Studio dürfen nur die gebuchten Gäste.'],
        'fruehstueck' => ['q' => 'Gibt es Frühstück?', 'a' => 'Nein. Restaurants, Cafés und Bäcker sind aber fußläufig erreichbar.'],
        'regeln'      => ['q' => 'Altersgrenze und Haustiere?', 'a' => 'Gäste ab 18 Jahren. Hunde und andere Haustiere sind nicht erlaubt.'],
    ],

    // FAQ-Gruppen auf der Startseite (Nutzer 25.11.2026: übersichtlicher). Schlüssel = Überschrift aus 'ui' (übersetzbar)
    'faq_groups' => [
        'faq_g_book'    => ['personen', 'inklusive', 'zahlung', 'storno'],
        'faq_g_arrival' => ['ankunft', 'anfahrt'],
        'faq_g_studio'  => ['mitbringen', 'party', 'fruehstueck', 'regeln'],
    ],

    // Landingpage: Überschrift je Anzeige über ?anlass=… TODO: Kunde gibt Texte frei.
    'occasions' => [
        'default'      => ['title' => 'Eure Nacht mit eigenem Whirlpool', 'lead' => 'Übernachtung in einem Private Spa – mitten in Hamburg.'],
        'geburtstag'   => ['title' => 'Das perfekte Geschenk zum Birthday', 'lead' => 'Überrascht euren Lieblingsmenschen mit einer Nacht mit eigenem Whirlpool.'],
        'jahrestag'    => ['title' => 'Euer Jahrestag mit eigenem Whirlpool', 'lead' => 'Zweisamkeit und Entspannung – mitten in Hamburg.'],
        'antrag'       => ['title' => 'Ein Antrag, den ihr nie vergesst', 'lead' => 'Ein romantisches Refugium mit eigenem Whirlpool – mitten in Hamburg.'],
        'auszeit'      => ['title' => 'Eine Nacht nur für euch zwei', 'lead' => 'Die spontane Kinderauszeit mit eigenem Whirlpool – mitten in Hamburg.'],
        'maedelsabend' => ['title' => 'Euer Mädelsabend mit eigenem Whirlpool', 'lead' => 'Bis zu 8 Personen, ein Private Spa nur für euch – mitten in Hamburg.'],
    ],

    // ---------- Anlassseiten für Kaufsuchen (SEO-Fahrplan 12/2026, Tabelle 4), Vorlage anlass.php ----------
    // Adresse = Schlüssel (endet immer auf „-hamburg“, siehe .htaccess). Erst mit 'live' => true online, verlinkt und in der Sitemap.
    // Vorher Vorschau mit noindex: /valentinstag-hamburg?vorschau=1
    // Platzhalter in allen Texten: {price_week}, {price_weekend} (2 Personen), {price_group}, {price_group_weekend} (bis zu 8 Personen, aus 'prices' → 'groups'), {capacity}, {checkin}, {checkout}.
    // Andere Sprachen: Eintrag 'landings' => [slug => [nur Texte]] in inc/lang/<code>.php; fehlt er, gibt es die Seite nur auf Deutsch.
    // Felder:
    //   nav (Linktext Menü/Footer), menu (true = im Hauptmenü), audience (Querverweis von /paare bzw. /gruppen),
    //   title, description (Suchergebnis), eyebrow, h1, lead, lead_short (Handy), hero, hero_m, hero_alt, hero_dim (stärker abdunkeln),
    //   intro (title, paras, images = [[Bild, Alt], [Bild, Alt]]: eigener Einleitungstext mit zwei Fotos),
    //   why (title, items = eigene Ideen [title, text]; ersatzweise first = Titel aus 'auszeit'; image, image_alt),
    //   dates (optional: Termine mit Preis statt der allgemeinen Preiskarten, gleiche Stelle; 'card' = Index in prices.cards),
    //   faq (Schlüssel), faq_extra, closing,
    //   closing_image/closing_alt (optional, sonst Titelbild).
    //   chip (optional): deutscher Text einer Kapsel aus audiences[...]['occasions']; die Kapsel verlinkt dann auf diese Seite.
    // {price_group_pp} = Gruppenpreis unter der Woche geteilt durch capacity.max (aufgerundet).
    // Neue Seite = Block kopieren, eigene Texte (keine Merkmale-Liste), nur Fakten aus dieser Datei.
    'landings' => [
        // ENTWURF 10.12.2026, Texte neu geschrieben (Nutzer 10.12.2026: eigene Texte, echte Ideen statt der üblichen Merkmale).
        // Nur Fakten aus dieser Datei (Ausstattung, Zeiten, Regeln), Preise aus Smoobu (geprüft 10.12.2026).
        // TODO Kunde: Texte freigeben, vor dem Livegang Valentinspreise in Smoobu erneut prüfen. Ziel laut Fahrplan: live bis 10.01.2027.
        'valentinstag-hamburg' => [
            'live'     => false,
            'menu'     => true,
            'audience' => ['paare'],
            'nav'      => 'Valentinstag',
            'title'    => 'Valentinstag in Hamburg – Übernachtung mit eigenem Whirlpool | WhirlStudio',
            'description' => 'Valentinstag 2027 in Hamburg: ein ganzes Apartment mit eigenem Whirlpool, vom Abend bis zum nächsten Morgen. Valentinsnacht 14.02. für {price_week}, Wochenende 12.–14.02. für {price_weekend}.',
            'eyebrow'  => 'Valentinstag 2027 · Hamburg',
            'h1'       => 'Valentinstag in Hamburg mit eigenem Whirlpool',
            'lead'     => 'Kein Tisch mit Zeitlimit, kein Spa im Stundentakt: Am Valentinstag gehört euch ein ganzes Apartment mit Whirlpool – vom Abend bis zum nächsten Morgen.',
            'lead_short' => 'Ein ganzes Apartment mit Whirlpool – vom Abend bis zum Morgen.',
            'hero'     => 'vibe-paar-herz', // vorher paare-hero (gleiches Titelbild wie /paare)
            'hero_m'   => 'vibe-paar-herz-m',
            'hero_dim' => true, // weiße Silhouetten: Titelbild stärker abdunkeln
            'hero_alt' => 'Pärchen-Silhouette formt auf dem Bett mit Rosenblättern ein Herz mit den Händen, daneben eine Pralinenschachtel – im Studio VIBE mit Kronleuchter und Kaminfeuer',
            'intro' => [
                'title' => 'Mehr als ein Abendessen zu zweit',
                'paras' => [
                    'Rosen, ein schönes Abendessen und danach nach Hause? Macht euren Valentinstag dieses Jahr zu etwas Besonderem. Im WhirlStudio in Hamburg gehört euch ein ganzes Apartment mit über 100 m², einem großen Whirlpool mit rund 37 °C, stimmungsvollem Ambiente-Licht und einem gemütlichen Boxspringbett.',
                    'Gestaltet euren Abend ganz nach euren Vorstellungen: mit euren Lieblingsgetränken, romantischer Deko und eurer eigenen Playlist. Genießt das warme Wasser, kuschelt euch aufs Sofa und lasst den Abend ohne Zeitdruck ausklingen. Und das Schönste daran? Am nächsten Morgen wacht ihr noch immer mitten in eurer kleinen Auszeit auf.',
                ],
                'images' => [
                    ['vibe-schlafzimmer-kerzen', 'Schlafzimmer mit Kronleuchter, Kerzen und Rosenblättern auf dem Bett'],
                    ['pretty-esszimmer', 'Esszimmer mit weißen Stühlen, Kronleuchter und Spiegeln'],
                ],
            ],
            'why' => [
                'title' => 'Ideen für euren Valentinstag',
                'items' => [
                    ['title' => 'Candle-Light-Dinner, selbst gekocht', 'text' => 'Im PRETTY wartet ein großer Esstisch unter dem Kronleuchter, dazu eine Küche mit Herd und Ofen (im VIBE mit Herd). Kocht zusammen euer Lieblingsessen – Gläser und Geschirr sind da.'],
                    ['title' => 'Erst essen gehen, dann abtauchen', 'text' => 'Lieber bekochen lassen? Restaurants in Hohenfelde erreicht ihr zu Fuß. Danach geht es satt und glücklich zurück – und der Whirlpool wartet schon auf euch.'],
                    ['title' => 'Dekoriert für euch zwei', 'text' => 'Herzballons, Kerzen, Rosen auf dem Bett, eine Girlande mit euren Lieblingsfotos: Bringt mit, was zu euch passt, und macht das Studio zu eurem ganz eigenen Liebesnest.'],
                    ['title' => 'Euer Sekt, eure Pralinen', 'text' => 'Bringt euren Lieblingssekt, Zutaten für Cocktails oder Erdbeeren einfach mit. Keine Getränkekarte, keine Pauschale – ihr genießt genau das, was ihr am liebsten mögt.'],
                    ['title' => 'Kaminfeuer am Whirlpool', 'text' => 'Direkt am Whirlpool hängt ein großer TV (im PRETTY 75″, im VIBE 65″). Lasst ein Kaminfeuer laufen, stellt die LED-Beleuchtung auf eure Farbe und schaltet die 40 LED-Kerzen an.'],
                    ['title' => 'Ausschlafen, dann Frühstück um die Ecke', 'text' => 'In aller Ruhe aufwachen, noch ein bisschen kuscheln – und dann in eines der gemütlichen Cafés in der Nähe. Euer Gästebetreuer verrät euch gern seine Tipps.'],
                ],
                'image' => 'paare-silhouette',
                'image_alt' => 'Pärchen-Silhouette stößt im beleuchteten Whirlpool an, umgeben von Herzballons, Kerzen und Kaminfeuer',
            ],
            'dates' => [
                'title' => 'Eure Termine zum Valentinstag 2027',
                'text'  => 'Der 14. Februar fällt auf einen Sonntag. Ihr habt die Wahl: die Valentinsnacht von Sonntag auf Montag zum Preis unter der Woche oder das ganze Wochenende davor – mit zwei Abenden im Whirlpool und einem Samstag für Hamburg dazwischen.',
                'items' => [
                    ['tag' => 'Valentinsnacht', 'when' => 'Sonntag, 14.02. → Montag, 15.02.2027', 'card' => 0],
                    ['tag' => 'Valentinswochenende', 'when' => 'Freitag, 12.02. → Sonntag, 14.02.2027', 'card' => 1],
                ],
                'note'  => 'Am Wochenende bucht ihr mindestens 2 Nächte. Ob euer Termin noch frei ist, seht ihr im Kalender.',
            ],
            'faq' => ['mitbringen', 'inklusive', 'ankunft', 'storno'],
            'faq_extra' => [
                ['q' => 'Was kostet der Valentinstag 2027 im WhirlStudio?', 'a' => 'Der 14. Februar 2027 ist ein Sonntag. Die Nacht von Sonntag auf Montag kostet {price_week} für 2 Personen, das Wochenende von Freitag, 12.02., bis Sonntag, 14.02., {price_weekend} für 2 Nächte. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
                ['q' => 'Kann ich das Apartment vorher heimlich dekorieren?', 'a' => 'Wenn ihr eine Überraschung plant, schreibt uns vorher per WhatsApp oder E-Mail. Auf Wunsch geht die Ankunft auch ohne persönlichen Check-in – wir klären gemeinsam, was möglich ist.'],
            ],
            'closing' => 'Sichert euch eure Valentinsnacht',
        ],

        // ENTWURF 10.12.2026, Texte neu geschrieben (Nutzer 10.12.2026). TODO Kunde: Texte freigeben. Ziel laut Fahrplan: live bis 17.01.2027.
        // Bewusst ohne Preisvergleich mit anderen Anbietern (Fahrplan: „3 Std. für 500 €“): fremde Preise stehen nicht in content.php
        // und vergleichende Werbung muss nachprüfbar sein (UWG § 6). TODO Kunde: Vergleich mit Quelle liefern, falls gewünscht.
        'private-spa-hamburg' => [
            'live'     => false,
            'menu'     => false,
            'audience' => ['paare', 'gruppen'],
            'nav'      => 'Private Spa über Nacht',
            'title'    => 'Private Spa in Hamburg über Nacht – mit eigenem Whirlpool | WhirlStudio',
            'description' => 'Private Spa in Hamburg für eine ganze Nacht statt ein paar Stunden: eigener Whirlpool, über 100 m² nur für euch, Check-out {checkout}. Ab {price_week} für 2 Personen.',
            'eyebrow'  => 'Private Spa · Hamburg',
            'h1'       => 'Private Spa in Hamburg – die ganze Nacht für euch',
            'lead'     => 'Kein Stundentakt, kein Blick auf die Uhr: ein ganzes Apartment mit eigenem Whirlpool, vom Abend bis zum nächsten Morgen.',
            'lead_short' => 'Euer eigener Whirlpool – die ganze Nacht, ohne Stundentakt.',
            'hero'     => 'vibe-pool-deko',
            'hero_m'   => 'vibe-pool-deko-m',
            'hero_alt' => 'Whirlpool mit Herzballon, Kerzen und Kamin-Bild auf dem TV im Studio VIBE',
            'intro' => [
                'title' => 'Warum nur zwei Stunden?',
                'paras' => [
                    'Kaum habt ihr richtig abgeschaltet, ist die gebuchte Spa-Zeit schon wieder vorbei. Im WhirlStudio ist das anders: Hier genießt ihr euer Private Spa in Hamburg eine ganze Nacht lang, ganz privat und ohne andere Gäste.',
                    'Auf über 100 m² erwartet euch ein großer, angenehm warmer Whirlpool, ein Wohnzimmer mit XXL-Couch, eine eigene Küche, ein Duschbad und ein separates Schlafzimmer mit Boxspringbett. Ob ihr den ganzen Abend im Wasser verbringt, gemeinsam einen Film schaut oder einfach die Ruhe genießt, entscheidet allein ihr. Kein Zeitdruck, kein festes Programm, nur eure persönliche Auszeit.',
                ],
                'images' => [
                    ['vibe-pool-kerze', 'Beleuchteter Whirlpool mit Kerze, Herzballons und Kaminfeuer auf dem TV im Studio VIBE'], // vorher ws-10 (Düsen-Nahaufnahme, Nutzer 10.12.2026: sieht nicht gut aus)
                    ['ws-17', 'Wohnbereich mit weißer XXL-Couch, Hängesessel und Whirlpool'],
                ],
            ],
            'why' => [
                'title' => 'Euer Private Spa über Nacht',
                'items' => [
                    ['title' => 'Baden, so oft ihr wollt', 'text' => 'Kein Zeitfenster, das abläuft, kein Klopfen an der Tür. Der Whirlpool mit rund 37 °C gehört euch vom Abend bis zum nächsten Morgen.'],
                    ['title' => 'Frisches Wasser für jede Buchung', 'text' => 'Vor jedem Aufenthalt wird der Whirlpool desinfiziert und neu mit Frischwasser befüllt. Ihr badet nie im Wasser der Gäste vor euch.'],
                    ['title' => 'Ein ganzes Apartment statt eines Raums', 'text' => 'Über 100 m² nur für euch, mitten in Hamburg-Hohenfelde: Wohnzimmer, Schlafzimmer, Küche und Duschbad. Keine Rezeption, keine anderen Gäste.'],
                    ['title' => 'Stimmung, wie ihr sie wollt', 'text' => 'Individuelle LED-Beleuchtung, 40 LED-Kerzen und ein großer TV direkt am Whirlpool, auf dem ein Kaminfeuer flackert.'],
                    ['title' => 'Zu zweit oder mit Freundinnen', 'text' => 'Die Studios sind für {capacity} buchbar. Perfekt für ein Spa-Date zu zweit genauso wie für einen Wellness-Abend mit euren Liebsten.'],
                    ['title' => 'Snacks und Getränke mitbringen', 'text' => 'Keine Getränkekarte, keine Pauschale. Gläser, Geschirr und Kaffeemaschine stehen bereit, Kaffee und Tee sind inklusive.'],
                ],
                'image' => 'pretty-pool-kerze', // vorher pool-herz (fast gleiches Motiv wie Titel- und Einleitungsbild aus VIBE)
                'image_alt' => 'Whirlpool mit blauer Beleuchtung, Kerze und Herzballons im Studio PRETTY',
            ],
            'faq' => ['inklusive', 'mitbringen', 'ankunft', 'fruehstueck', 'storno'],
            'faq_extra' => [
                // Hygiene-Frage stand bis 25.11.2026 in 'faq' (beim Kürzen entfallen), Text unverändert vom Kunden
                ['q' => 'Wie sauber ist der Whirlpool?', 'a' => 'Für jede neue Buchung wird der Whirlpool aufwendig desinfiziert und neu mit Frischwasser befüllt. Bitte vor der Nutzung duschen und keine Zusätze wie Shampoo, Badezusätze oder Rosenblätter ins Wasser geben.'],
                ['q' => 'Können wir das Private Spa auch nur für ein paar Stunden buchen?', 'a' => 'Nein. Bei uns gibt es keine stundenweise Buchung: Ihr bucht immer eine ganze Nacht, Check-in {checkin}, Check-out am nächsten Morgen {checkout}.'],
            ],
            'closing' => 'Euer Private Spa für die ganze Nacht',
        ],

        // ENTWURF 14.12.2026 (Nutzer: Seiten für JGA, Heiratsantrag und Geburtstag anlegen). Nur Fakten aus dieser Datei.
        // TODO Kunde: Texte freigeben. Ziel laut Fahrplan: JGA bis Ende Januar, Antrag und Geburtstag im Februar 2027.
        'junggesellinnenabschied-hamburg' => [
            'live'     => false,
            'chip'     => 'Junggesellinnenabschied', // Kapsel auf /paare bzw. /gruppen wird zum Link, sobald live
            'menu'     => false,
            'audience' => ['gruppen'],
            'nav'      => 'Junggesellinnenabschied',
            'title'    => 'Junggesellinnenabschied in Hamburg – Private Spa mit Whirlpool | WhirlStudio',
            'description' => 'JGA in Hamburg: ein ganzes Apartment mit riesigem Whirlpool für bis zu 8 Personen, eigene Getränke und Deko erlaubt. Ab {price_group} pro Nacht für die ganze Gruppe.',
            'eyebrow'  => 'Junggesellinnenabschied · Hamburg',
            'h1'       => 'Junggesellinnenabschied in Hamburg mit eigenem Whirlpool',
            'lead'     => 'Die Braut, ihre Mädels und ein ganzes Apartment nur für euch: riesiger Whirlpool, XXL-Couch und Platz für bis zu 8 – vom Abend bis zum nächsten Morgen.',
            'lead_short' => 'Ein ganzes Apartment mit Whirlpool – für bis zu 8 Personen.',
            'hero'     => 'pretty-jga-tanz', // vorher hero-party
            'hero_m'   => 'pretty-jga-tanz-m',
            'hero_dim' => true, // weiße Silhouetten: Titelbild stärker abdunkeln
            'hero_alt' => 'Silhouetten: Braut mit Schleier und drei Freundinnen tanzen im Konfetti vor dem Whirlpool, umgeben von Ballons – im Studio PRETTY',
            'intro' => [
                'title' => 'Der JGA, über den alle noch lange reden',
                'paras' => [
                    'Die besten Erinnerungen entstehen gemeinsam. Feiert euren Junggesellinnenabschied in Hamburg in einem privaten Apartment mit über 100 m², einem riesigen Whirlpool für bis zu sechs Personen gleichzeitig, einer XXL-Couch und stimmungsvoller Beleuchtung.',
                    'Dreht eure Lieblingsmusik auf, stoßt auf die Braut an und genießt einen Abend ganz unter euch. Getränke, Snacks und Deko bringt ihr einfach selbst mit und gestaltet euren JGA so, wie er zu euch passt. Und wenn euch später noch nach einem Abstecher ins Hamburger Nachtleben ist, erreicht ihr die Lange Reihe und die Außenalster bequem zu Fuß.',
                ],
                'images' => [
                    ['pretty-jga-sofa', 'Silhouetten: Braut mit Schleier und Freundinnen stoßen auf der Couch mit Sekt an – Wohnzimmer im Studio PRETTY mit Ballons und Kerzen'],
                    ['vibe-maedels-bett', 'Silhouetten: vier Freundinnen mit Sekt und Kissen auf dem großen Bett im Studio VIBE, unter dem Kronleuchter'],
                ],
            ],
            'why' => [
                'title' => 'Ideen für euren JGA',
                'items' => [
                    ['title' => 'Sektempfang im Whirlpool', 'text' => 'Stoßt gleich nach der Ankunft auf die Braut an – im Whirlpool mit rund 37 °C, in dem 6 von euch gleichzeitig Platz haben. Gläser sind da, den Sekt bringt ihr mit.'],
                    ['title' => 'Alles im Bride-Style', 'text' => 'Schärpe, Ballons, Girlanden, eine Fotowand: Bringt mit, was ihr für die Braut geplant habt, und macht das ganze Studio zu ihrer Bühne.'],
                    ['title' => 'Spiele rund um die XXL-Couch', 'text' => 'Wie gut kennt ihr die Braut? Quiz, Bingo oder ein Brautkleid aus Klopapier – auf und rund um die XXL-Couch habt ihr alle Platz.'],
                    ['title' => 'Pizza, Fingerfood oder selbst gekocht', 'text' => 'Lasst euch Essen liefern oder kocht zusammen: Im PRETTY gibt es einen großen Esstisch, Herd und Ofen, im VIBE eine Küche mit Herd und Bartisch.'],
                    ['title' => 'Später noch raus in die Stadt', 'text' => 'Die Lange Reihe und die Außenalster erreicht ihr zu Fuß, zur U-Bahn sind es ca. 5 Minuten. Und wenn ihr zurückkommt, wartet der Whirlpool.'],
                    ['title' => 'Oder gleich das ganze Wochenende', 'text' => 'Zwei Nächte von Freitag bis Sonntag für {price_group_weekend}, für bis zu 8 Personen – mit einem ganzen Samstag für Hamburg dazwischen.'],
                ],
                'image' => 'gruppen-whirlpool',
                'image_alt' => 'Vier Frauen-Silhouetten stoßen im beleuchteten Whirlpool mit Sekt an, umgeben von Herzballons, Kerzen und Kaminfeuer',
            ],
            'faq' => ['personen', 'party', 'mitbringen', 'ankunft', 'storno'],
            'faq_extra' => [
                ['q' => 'Was kostet ein JGA im WhirlStudio?', 'a' => 'Für bis zu 8 Personen kostet eine Nacht unter der Woche {price_group}, das Wochenende von Freitag bis Sonntag {price_group_weekend} für 2 Nächte. Unter der Woche sind das bei 8 Personen rund {price_group_pp} pro Person. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
                ['q' => 'Passen alle in den Whirlpool?', 'a' => 'Der Whirlpool ist für 6 Personen gemacht. Seid ihr zu acht, wechselt ihr euch einfach ab.'],
            ],
            'closing' => 'Feiert die Braut mit eigenem Whirlpool',
            'closing_image' => 'party-wohnzimmer', // vorher maedelsabend (fast gleiches Motiv wie pretty-jga-sofa)
            'closing_alt' => 'Wohnzimmer mit XXL-Couch, Kerzen und Ballons an der Decke',
        ],

        // ENTWURF 14.12.2026. TODO Kunde: Texte freigeben.
        'heiratsantrag-hamburg' => [
            'live'     => false,
            'chip'     => 'Antrag', // Kapsel auf /paare bzw. /gruppen wird zum Link, sobald live
            'menu'     => false,
            'audience' => ['paare'],
            'nav'      => 'Heiratsantrag',
            'title'    => 'Heiratsantrag in Hamburg – im Private Spa mit eigenem Whirlpool | WhirlStudio',
            'description' => 'Heiratsantrag in Hamburg ohne Publikum: ein ganzes Apartment mit Whirlpool, Kerzenlicht und eurer Deko – die ganze Nacht nur für euch zwei. Ab {price_week} pro Nacht.',
            'eyebrow'  => 'Heiratsantrag · Hamburg',
            'h1'       => 'Heiratsantrag in Hamburg – ganz ohne Publikum',
            'lead'     => 'Kein Restaurant, in dem alle zuschauen: Macht euren Antrag dort, wo nur ihr zwei seid – bei Kerzenlicht, mit eigenem Whirlpool und der ganzen Nacht für euch.',
            'lead_short' => 'Euer Antrag bei Kerzenlicht – mit Whirlpool, ganz ohne Publikum.',
            'hero'     => 'pretty-antrag', // vorher romantik-pool
            'hero_m'   => 'vibe-antrag-m', // Hochformat aus dem VIBE-Motiv, beim PRETTY-Motiv passen nicht beide Figuren hinein
            'hero_dim' => true, // weiße Silhouetten: Titelbild stärker abdunkeln
            'hero_alt' => 'Silhouetten: Er kniet mit Ring vor ihr, sie hält überrascht die Hände vors Gesicht – im Wohnzimmer mit Ballons und Kerzen',
            'intro' => [
                'title' => 'Der Moment gehört nur euch',
                'paras' => [
                    'Es gibt Momente im Leben, die man nie vergisst. Euer Heiratsantrag sollte einer davon sein. Im WhirlStudio in Hamburg erwartet euch ein ganzes Apartment, in dem ihr diesen besonderen Augenblick ungestört und in romantischer Atmosphäre erleben könnt.',
                    'Rosen, stimmungsvolles Licht, eure gemeinsame Lieblingsmusik und natürlich der Ring: Gestaltet den Moment genau so, wie ihr ihn euch vorstellt. Und nach dem Ja beginnt der schönste Teil des Abends. Stoßt gemeinsam im warmen Whirlpool an, träumt von eurer Zukunft und wacht am nächsten Morgen zum ersten Mal als Verlobte auf.',
                ],
                'images' => [
                    ['vibe-schlafzimmer-deko', 'Schlafzimmer mit Kronleuchter, Rosenblättern und Kamin-Bild auf dem TV'],
                    ['rosenbett', 'Bett mit einem Herz aus Rosenblättern'],
                ],
            ],
            'why' => [
                'title' => 'So plant ihr euren Antrag',
                'items' => [
                    ['title' => 'Die Überraschung vorbereiten', 'text' => 'Soll der Antrag eine Überraschung werden? Schreibt uns vorher per WhatsApp oder E-Mail – gemeinsam sorgen wir dafür, dass euer Schatz bis zum großen Moment nichts ahnt.'],
                    ['title' => 'Ein Meer aus Lichtern', 'text' => 'Individuelle LED-Beleuchtung und 40 LED-Kerzen sind schon da. Bringt dazu Rosen, Herzballons oder eine Lichterkette mit eurer Frage mit.'],
                    ['title' => 'Den richtigen Moment abwarten', 'text' => 'Beim Candle-Light-Dinner am Esstisch, auf der XXL-Couch oder im warmen Whirlpool – ihr habt die ganze Nacht, um den perfekten Augenblick zu finden.'],
                    ['title' => 'Ein Herz aus Rosen', 'text' => 'Ein Herz aus Rosenblättern auf dem Bett, Kerzenschein ringsum – so wird schon der erste Blick ins Schlafzimmer zum Gänsehautmoment.'],
                    ['title' => 'Anstoßen nach dem Ja', 'text' => 'Bringt euren Lieblingssekt mit – die Gläser stehen schon bereit, eine Getränkepauschale gibt es nicht.'],
                    ['title' => 'Kein Heimweg, kein Taxi', 'text' => 'Ihr bleibt die ganze Nacht. Am nächsten Morgen findet ihr Cafés und Bäcker zu Fuß – für das erste Frühstück als Verlobte.'],
                ],
                'image' => 'paare-silhouette',
                'image_alt' => 'Pärchen-Silhouette stößt im beleuchteten Whirlpool an, umgeben von Herzballons, Kerzen und Kaminfeuer',
            ],
            'faq' => ['mitbringen', 'ankunft', 'inklusive', 'storno'],
            'faq_extra' => [
                ['q' => 'Was kostet eine Nacht für den Antrag?', 'a' => 'Für 2 Personen kostet eine Nacht unter der Woche {price_week}, das Wochenende von Freitag bis Sonntag {price_weekend} für 2 Nächte. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
                ['q' => 'Kann ich das Studio vor dem Antrag allein vorbereiten?', 'a' => 'Schreibt uns vorher per WhatsApp oder E-Mail. Auf Wunsch geht die Ankunft auch ohne persönlichen Check-in – wir klären gemeinsam, was möglich ist.'],
            ],
            'closing' => 'Euer Ja mit eigenem Whirlpool',
        ],

        // ENTWURF 14.12.2026. TODO Kunde: Texte freigeben.
        'geburtstag-hamburg' => [
            'live'     => false,
            'chip'     => 'Geburtstag', // Kapsel auf /paare bzw. /gruppen wird zum Link, sobald live
            'menu'     => false,
            'audience' => ['paare', 'gruppen'],
            'nav'      => 'Geburtstag',
            'title'    => 'Geburtstag in Hamburg feiern – Private Spa mit Whirlpool | WhirlStudio',
            'description' => 'Geburtstag in Hamburg mal anders: ein ganzes Apartment mit eigenem Whirlpool, zu zweit oder mit bis zu 8 Personen. Eigene Getränke, Torte und Deko erlaubt. Ab {price_week} pro Nacht.',
            'eyebrow'  => 'Geburtstag · Hamburg',
            'h1'       => 'Geburtstag feiern in Hamburg – mit eigenem Whirlpool',
            'lead'     => 'Zu zweit als Überraschung oder mit euren Liebsten: ein ganzes Apartment mit Whirlpool, eure Torte, eure Deko – und die ganze Nacht zum Feiern.',
            'lead_short' => 'Zu zweit oder mit bis zu 8 – ein ganzes Apartment mit Whirlpool.',
            'hero'     => 'pretty-geburtstag-gruppe', // vorher paare-geburtstag (jetzt in der Einleitung)
            'hero_m'   => 'pretty-geburtstag-gruppe-m',
            'hero_dim' => true, // weiße Silhouetten: Titelbild stärker abdunkeln
            'hero_alt' => 'Silhouetten: vier Freunde feiern mit Torte und Sekt vor dem Whirlpool, umgeben von Ballons und Kerzen – im Studio PRETTY',
            'intro' => [
                'title' => 'Ein Geburtstag, der in Erinnerung bleibt',
                'paras' => [
                    'Warum nicht einmal ganz anders feiern? Ob als Überraschung für euren Lieblingsmenschen oder als gemeinsamer Abend mit Freunden: Im WhirlStudio in Hamburg wird aus einem Geburtstag ein besonderes Erlebnis.',
                    'Auf über 100 m² erwarten euch ein riesiger Whirlpool, eine gemütliche XXL-Couch, stimmungsvolles Ambiente-Licht und ausreichend Platz für bis zu acht Personen. Bringt eure Lieblingsgetränke, Snacks und Geburtstagsdeko mit, legt eure Musik auf und feiert ganz nach euren Vorstellungen. Das schönste Geschenk sind schließlich die Erinnerungen, die ihr gemeinsam schafft.',
                ],
                'images' => [
                    ['paare-geburtstag', 'Pärchen-Silhouetten: Sie bringt eine Torte mit Wunderkerze, er jubelt – vor dem Whirlpool, umgeben von Ballons und Kerzen'], // großes Bild (Nutzer 14.12.2026: getauscht)
                    ['pretty-geschenk', 'Silhouetten: Er überreicht ihr auf der Couch ein Geschenk, sie freut sich – Wohnzimmer im Studio PRETTY mit Ballons und Kerzen'],
                ],
            ],
            'why' => [
                'title' => 'Ideen für euren Geburtstag',
                'items' => [
                    ['title' => 'Torte um Mitternacht', 'text' => 'Bringt die Torte mit, versteckt sie in der Küche und zündet um Punkt 0 Uhr die Kerzen an. Teller, Gläser und Kaffeemaschine sind da.'],
                    ['title' => 'Das Studio in Geburtstagsfarben', 'text' => 'Zahlenballons, Girlanden, Luftschlangen: Dekoriert, wie es dem Geburtstagskind gefällt – damit schon der erste Blick ins Studio für große Augen sorgt.'],
                    ['title' => 'Zu zweit: die Überraschungsnacht', 'text' => 'Sagt nur „Pack eine Tasche“ – den Rest erledigt das Studio: Whirlpool, Kerzenlicht, Boxspringbett und am Morgen ein Geburtstagskind, das am liebsten gar nicht mehr gehen will.'],
                    ['title' => 'Mit Freunden: Feiern im Private Spa', 'text' => 'Bis zu 8 Personen, 6 davon gleichzeitig im Whirlpool. Getränke und Snacks bringt ihr selbst mit, ohne Pauschale.'],
                    ['title' => 'Geburtstagsessen selbst gemacht', 'text' => 'Im PRETTY wartet ein großer Esstisch mit Kronleuchter, dazu Herd und Ofen. Im VIBE gibt es eine Küche mit Herd und Bartisch.'],
                    ['title' => 'Am Morgen danach', 'text' => 'Bäcker und Cafés sind zu Fuß erreichbar – für einen Geburtstag, der länger dauert als ein Abend.'],
                ],
                'image' => 'vibe-pool-tisch',
                'image_alt' => 'Whirlpool mit Erdbeeren, Sekt, Kerzen und Herzballon im Studio VIBE',
            ],
            'faq' => ['personen', 'party', 'mitbringen', 'ankunft', 'storno'],
            'faq_extra' => [
                ['q' => 'Was kostet eine Geburtstagsnacht?', 'a' => 'Unter der Woche {price_week} für 2 Personen oder {price_group} für bis zu 8 Personen. Am Wochenende (Freitag bis Sonntag, 2 Nächte) {price_weekend} bzw. {price_group_weekend}. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
            ],
            'closing' => 'Feiert euren Geburtstag mit eigenem Whirlpool',
        ],

        // ENTWURF 15.12.2026 (Nutzer: „Jahrestag klingt gut“). Nur Fakten aus dieser Datei. TODO Kunde: Texte freigeben.
        'jahrestag-hamburg' => [
            'live'     => false,
            'chip'     => 'Jahrestag', // Kapsel auf /paare wird zum Link, sobald live
            'menu'     => false,
            'audience' => ['paare'],
            'nav'      => 'Jahrestag',
            'title'    => 'Jahrestag in Hamburg – Übernachtung mit eigenem Whirlpool | WhirlStudio',
            'description' => 'Jahrestag oder Hochzeitstag in Hamburg: ein ganzes Apartment mit eigenem Whirlpool, Kerzenlicht und der ganzen Nacht für euch zwei. Ab {price_week} pro Nacht.',
            'eyebrow'  => 'Jahrestag · Hamburg',
            'h1'       => 'Jahrestag in Hamburg feiern – mit eigenem Whirlpool',
            'lead'     => 'Ein Jahr, fünf oder zwanzig: Feiert euren Jahrestag oder Hochzeitstag dort, wo nur ihr zwei seid – mit eigenem Whirlpool, Kerzenlicht und der ganzen Nacht für euch.',
            'lead_short' => 'Euer Jahrestag zu zweit – mit Whirlpool und der ganzen Nacht.',
            'hero'     => 'romantik-pool',
            'hero_m'   => 'romantik-hochkant',
            'hero_alt' => 'Whirlpool mit Kerzen und Herzballon, davor ein Tischchen mit Sekt und Erdbeeren',
            'intro' => [
                'title' => 'Zeit zu zweit, ganz ohne Alltag',
                'paras' => [
                    'Zwischen Arbeit, Terminen und alltäglichen Verpflichtungen bleibt oft zu wenig Zeit füreinander. Euer Jahrestag ist die perfekte Gelegenheit, den Alltag hinter euch zu lassen und euch wieder ganz aufeinander zu konzentrieren.',
                    'Im WhirlStudio in Hamburg gehört euch für eine Nacht ein ganzes Apartment mit warmem Whirlpool, stimmungsvollem Ambiente-Licht und einem gemütlichen Boxspringbett. Erinnert euch an eure ersten gemeinsamen Momente, stoßt auf das an, was ihr zusammen erlebt habt, und schmiedet neue Pläne. Ein Abend nur für euch und eure gemeinsame Geschichte.',
                ],
                'images' => [
                    ['pretty-esszimmer', 'Esszimmer mit weißen Stühlen, Kronleuchter und Spiegeln'],
                    ['pretty-schlafzimmer', 'Schlafzimmer mit Boxspringbett, Sessel und Herz aus Rosenblättern'],
                ],
            ],
            'why' => [
                'title' => 'Ideen für euren Jahrestag',
                'items' => [
                    ['title' => 'Zurück zum ersten Date', 'text' => 'Kocht das Essen von eurem ersten Date nach oder bringt den Wein mit, den ihr damals getrunken habt. Küche, Gläser und Geschirr sind da.'],
                    ['title' => 'Eure Geschichte an der Wand', 'text' => 'Hängt eine Girlande mit euren schönsten Fotos aus den gemeinsamen Jahren auf – ein kleiner Spaziergang durch eure Geschichte, mitten im Studio.'],
                    ['title' => 'Candle-Light-Dinner oder Restaurant', 'text' => 'Im PRETTY wartet ein großer Esstisch unter dem Kronleuchter. Lieber essen gehen? Restaurants in Hohenfelde erreicht ihr zu Fuß – und danach wartet der Whirlpool auf euch.'],
                    ['title' => 'Anstoßen auf die nächsten Jahre', 'text' => 'Bringt euren Lieblingssekt mit und stoßt im warmen Whirlpool an. Eine Getränkepauschale gibt es nicht.'],
                    ['title' => 'Kaminfeuer und Kerzenlicht', 'text' => 'Lasst auf dem großen TV am Whirlpool ein Kaminfeuer laufen, stellt die LED-Beleuchtung auf eure Farbe und schaltet die 40 LED-Kerzen an.'],
                    ['title' => 'Als Überraschung', 'text' => 'Ihr wollt euren Schatz überraschen? Schreibt uns vorher per WhatsApp oder E-Mail – gemeinsam sorgen wir dafür, dass die Überraschung gelingt.'],
                ],
                'image' => 'pretty-wohnzimmer-deko',
                'image_alt' => 'Wohnzimmer mit Ecksofa, Kerzen auf dem Couchtisch und Herzballons an der Decke',
            ],
            'faq' => ['mitbringen', 'inklusive', 'ankunft', 'storno'],
            'faq_extra' => [
                ['q' => 'Was kostet eine Nacht zum Jahrestag?', 'a' => 'Für 2 Personen kostet eine Nacht unter der Woche {price_week}, das Wochenende von Freitag bis Sonntag {price_weekend} für 2 Nächte. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
                ['q' => 'Kann ich das Studio als Überraschung vorbereiten?', 'a' => 'Schreibt uns vorher per WhatsApp oder E-Mail. Auf Wunsch geht die Ankunft auch ohne persönlichen Check-in – wir klären gemeinsam, was möglich ist.'],
            ],
            'closing' => 'Feiert euren Jahrestag mit eigenem Whirlpool',
        ],
    ],


    // Abschluss der Startseite. Zielgruppen- und Studioseiten nutzen die passende Überschrift aus 'occasions'.
    // TODO: Kunde gibt Texte frei (Feedback Kritik 11.11.2026: „Birthday“ / „Wellness-Übernachtungs-Abenteuer“ wirken holprig).
    'closing' => [
        'eyebrow' => 'Das perfekte Geschenk zum Birthday',
        'title'   => 'Bucht euer Wellness-Übernachtungs-Abenteuer',
    ],

    // Footer-Satz unter dem Logo. TODO: Kunde gibt Text frei.
    'footer_tagline' => 'Erlebt Hamburg – bucht euer Wellness-Übernachtungs-Abenteuer.',

    // Hausregeln unter dem Kalender am 18.11.2026 auf Nutzerwunsch entfernt (stehen weiter in AGB und FAQ „party“).

    // Wird derzeit nirgends angezeigt. Seit 24.11.2026 laut Kunde: Feiern erlaubt, nur nicht laut.
    'house_note' => 'Feiern ist erlaubt – nur bitte nicht laut. Die Ruhezeiten sind einzuhalten.',

    // Raumnamen in Bildunterschriften: Deutsch ist der Schlüssel, Übersetzung in inc/lang/*.php ('rooms')
    'rooms' => [],

    // Oberflächentexte der Templates (03.12.2026 aus den Templates hierher gezogen, damit sie übersetzbar sind).
    // {name} = Platzhalter, wird im Template gefüllt. Übersetzungen in inc/lang/en.php, tr.php, ru.php.
    'ui' => [
        // Sprachwahl
        'lang_label'    => 'Sprache',
        'legal_de_only' => 'Dieser Text ist nur auf Deutsch verfügbar. Die deutsche Fassung ist verbindlich.',
        // Kopf & Fuß
        'skip'          => 'Zum Inhalt springen',
        'home_aria'     => 'WhirlStudio Hamburg – Startseite',
        'nav_aria'      => 'Hauptmenü',
        'nav_home'      => 'Startseite',
        'menu_open'     => 'Menü öffnen',
        'studio'        => 'Studio',
        'address'       => 'Adresse',
        'contact'       => 'Kontakt',
        'discover'      => 'Entdecken',
        'maps'          => 'In Google Maps öffnen',
        'trust_meta'    => '{n} Bewertungen · Studio {studio} · Stand {date}',
        'legal_aria'    => 'Rechtliches',
        'imprint'       => 'Impressum',
        'privacy'       => 'Datenschutz',
        'terms'         => 'AGB',
        'cookie_settings' => 'Cookie-Einstellungen',
        'consent_title' => 'Darf’s ein Cookie sein?',
        'consent_text'  => 'Mit eurer Einwilligung laden wir den {pixel} und den {gtm}, mit denen wir messen, wie unsere Website genutzt wird und ob unsere Anzeigen funktionieren, und zeigen {reels} an (Datenübertragung jeweils auch in die USA). Ihr könnt die Einwilligung jederzeit unter „Cookie-Einstellungen“ widerrufen. Mehr in der {privacy} · {imprint}.',
        'consent_privacy' => 'Datenschutzerklärung',
        'consent_needed' => 'Nur notwendige',
        'consent_all'   => 'Alle akzeptieren',
        'close'         => 'Schließen',
        'img_prev'      => 'Vorheriges Bild',
        'img_next'      => 'Nächstes Bild',
        // Wiederkehrend
        'from_night'    => 'ab {price} pro Nacht für 2',
        'from'          => 'ab {price}',
        'checkin'       => 'Check-in {time}',
        'checkout'      => 'Check-out {time}',
        'see_studios'   => 'Studios ansehen',
        'prices'        => 'Preise',
        'faq'           => 'FAQ',
        'faq_short'     => 'Kurz beantwortet',
        'more'          => 'Mehr erfahren',
        'occasions_aria' => 'Anlässe',
        'also'          => 'Außerdem',
        'room_in_studio' => '{room} im Studio {studio}',
        // Startseite
        'home_title'    => 'WhirlStudio Hamburg – Übernachtung mit eigenem Whirlpool',
        'home_desc'     => 'Zwei Studios mit eigenem Whirlpool mitten in Hamburg: PRETTY & VIBE. Für Pärchen, Mädelsabende und Gruppen, {capacity}. Ab {price} pro Nacht. Check-in {checkin}.',
        'alt_strawberries' => 'Erdbeeren, Sektgläser und Kerzen vor dem Whirlpool',
        'alt_rosebed'   => 'Bett mit einem Herz aus Rosenblättern',
        'alt_closing'   => 'Beleuchteter Whirlpool mit Herzballons, Kerzen und Kaminfeuer auf dem TV', // Abschlussbild Startseite (pool-herz)
        'prices_text'   => 'Eure Auszeit im Private Spa',
        'steps_title'   => 'So einfach geht’s',
        'steps_text'    => 'Von der Buchung bis zum Whirlpool',
        'faq_text'      => 'Gut zu wissen',
        'faq_ask'       => 'Noch eine Frage offen?',
        // Seite /fragen und Querverweise (SEO-Fahrplan 12/2026)
        'faq_all'       => 'Alle Fragen',
        'faq_page_title' => 'Häufige Fragen – WhirlStudio Hamburg',
        'faq_page_h1'   => 'Häufige Fragen zu WhirlStudio Hamburg',
        'faq_page_desc' => 'Preise, Ankunft, Ausstattung und Hausregeln: Antworten auf die häufigsten Fragen zu den Studios mit eigenem Whirlpool in Hamburg.',
        'faq_page_lead' => 'Preise, Ankunft, Ausstattung und Hausregeln auf einen Blick.',
        'more_ideas'    => 'Passend dazu',
        'occ_title'     => 'Eure Anlässe',
        'occ_text'      => 'Ideen für euren besonderen Tag – und wie ihr ihn bei uns feiert.',
        'occ_more'      => 'Mehr erfahren',
        'preview_note'  => 'Vorschau: Diese Seite ist noch nicht veröffentlicht und wird von Suchmaschinen nicht erfasst.',
        // Zielgruppen
        'aud_desc'      => '{lead} Ab {price} pro Nacht, Check-in {checkin}.',
        'why_title'     => 'Warum WhirlStudio',
        // Studioseite
        'studio_title'  => 'Studio {name} – Apartment mit Whirlpool in Hamburg | WhirlStudio',
        'studio_desc'   => 'Studio {name} {tagline}: eigener Whirlpool, {size}, mitten in Hamburg-Hohenfelde. Ab {price} pro Nacht für 2.',
        'studio_alt'    => 'Whirlpool im Studio {name}',
        'studio_h1'     => 'Apartment mit Whirlpool in Hamburg', // H1-Zeile unter dem Studionamen (SEO-Fahrplan 12/2026), aus studio_title
        'features_title' => 'Ausstattung',
        'features_text' => 'Alles, was ihr für eure Auszeit braucht',
        'free_dates'    => 'Freie Termine',
        'book_studio'   => 'Studio {name} buchen',
        'images'        => 'Bilder',
        'other_studio'  => 'Das andere Studio',
        'or_rather'     => 'Oder lieber',
        'view_studio'   => 'Studio ansehen',
        // Galerie
        'carousel'      => 'Karussell',
        'image'         => 'Bild',
        'img_of'        => '{i} von {n}: {room}',
        'enlarge'       => 'Bild vergrößern: {alt}',
        // Buchungsseite
        'book_title'    => '{title} – WhirlStudio Hamburg',
        'book_desc'     => 'Übernachtung mit eigenem Whirlpool mitten in Hamburg. {price} pro Nacht für 2, inkl. MwSt. und Touristensteuer. Freie Termine direkt online ansehen.',
        'usp1_t'        => 'Eigener Whirlpool',
        'usp1'          => 'Für jeden Gast desinfiziert und frisch befüllt',
        'usp2_t'        => 'Nur für euch',
        'usp2'          => 'Ferienwohnung statt Hotel, {capacity}',
        'usp3_t'        => 'Mitten in Hamburg',
        'next_title'    => 'So geht es weiter',
        'next_text'     => 'Nach der Buchung',
        // Kalender
        'cal_price'     => 'Preis',
        'cal_price_note' => 'inkl. MwSt. & Touristensteuer',
        'cal_times'     => 'Ankunft & Abreise',
        'cal_after'     => 'Nach der Buchung',
        'cal_confirm'   => 'Bestätigung in 24 Std.',
        'cal_storno'    => 'Nicht kostenfrei stornierbar',
        'cal_questions' => 'Fragen?',
        'cal_write'     => 'Schreibt uns',
        'cal_loading'   => 'Kalender wird geladen …',
        'cal_fail'      => 'Der Buchungskalender konnte nicht geladen werden – vielleicht blockiert ein Werbeblocker ihn.',
        // Preise
        'prices_note'   => 'Alle Preise {note}. Buchbar für {capacity}. Kein Frühstück. Fragen? {wa} oder {mail}',
        // Bewertung
        'review_meta'   => '{label} auf {source} · {n} Bewertungen{studio} · Stand {date}',
        // Anfahrt
        'loc_eyebrow'   => 'Anfahrt',
        'loc_title'     => 'Mitten in Hamburg-{district}',
        'loc_note'      => '{note}. Restaurants und Cafés sind fußläufig erreichbar.',
        // Reels
        'reel_view'     => 'Reel auf Instagram ansehen',
        'reels_gate'    => 'Die Reels werden von Instagram (Meta) bereitgestellt. Beim Anzeigen werden Daten wie eure IP-Adresse an Meta übertragen, auch in die USA. Mehr in der {privacy}.',
        'reels_load'    => 'Reels anzeigen',
        'reels_profile' => 'Zum Instagram-Profil',
        // 404 & Rechtsseiten
        'nf_title'      => 'Seite nicht gefunden',
        'nf_text'       => 'Diese Seite gibt es nicht (mehr). Hier geht’s weiter:',
        'nf_home'       => 'Zur Startseite',
        'legal_desc'    => '{title} von WhirlStudio Hamburg.',
        'imprint_title' => 'Impressum',
        'privacy_title' => 'Datenschutzerklärung',
        'terms_title'   => 'Allgemeine Geschäftsbedingungen',
        // Social, Credits, Bewertungen, Partner (03.12.2026)
        'instagram'     => 'Instagram',
        'partners'      => 'Partner',
        'reviews_eyebrow' => 'Gästebewertungen',
        'reviews_title' => 'Das sagen unsere Gäste',
        'reviews_prev'  => 'Vorherige Bewertung',
        'reviews_next'  => 'Nächste Bewertung',
        'translated'    => 'Übersetzt aus dem Deutschen',
        // Strukturierte Daten
        'price_range'   => 'ab {price} pro Nacht',
        // Ergänzt beim Zusammenführen 10.12.2026 (Texte aus dem Stand vom 25.11.2026: WhatsApp, Gruppenpreis, Anfahrt, FAQ-Gruppen)
        'from_night_group' => 'ab {price} pro Nacht für max. {max} Personen',
        'via_wa'        => 'Per WhatsApp',
        'via_mail'      => 'Per E-Mail',
        'wa_write'      => 'WhatsApp schreiben',
        'email'         => 'E-Mail',
        'bookable_for'  => 'Buchbar für {capacity}',
        'usp3'          => 'in Alsternähe',
        'loc_transit'   => 'U-Bahn',
        'loc_parking'   => 'Parken',
        'map_label'     => 'Karte',
        'alt_intro_pool' => 'Drag-Künstlerin lässt im sprudelnden Whirlpool das Wasser spritzen, dahinter Herzballons und Kerzen',
        'alt_intro_bed' => 'Schlafzimmer mit Kronleuchter, Kaminfeuer auf dem TV, Kerzen und Rosenblättern auf dem Bett',
        'faq_g_book'    => 'Buchen & Preise',
        'faq_g_arrival' => 'Ankunft & Anfahrt',
        'faq_g_studio'  => 'Im Studio',
    ],
];
