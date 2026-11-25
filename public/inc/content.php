<?php
/**
 * EINZIGE Quelle für Texte, Preise, Zeiten, Kontakt, FAQ, Studios.
 * Herkunft: whirlstudio.de (Stand 11/2026), jb-wellness-suite.de (Ausstattung), Booking.com (Bewertung),
 * Kundenfeedback 05.11.2026 (bis 8 Personen, am 18.11.2026 korrigiert auf 6, Zielgruppen, Deko, keine Getränkepauschale, kein Zeitdruck).
 * TODO-Kommentare = vom Kunden zu bestätigen. Nichts erfinden.
 */

return [
    'brand' => 'WhirlStudio',
    'claim' => 'Private Spa · Hamburg',
    // Text aller Buchungs-Buttons (Header, Hero, Preise, Abschluss, mobile Leiste, Menü, Footer). Überall gleich.
    'book_label' => 'Termin buchen',

    'contact' => [
        // Keine Telefonnummer auf der Website (Nutzer 23.11.2026). Kontakt nur per E-Mail.
        'email'         => 'tim.beuermann@gmx.de', // Nutzer 23.11.2026
    ],

    'address' => [
        'street' => 'Mühlendamm 47',
        'zip'    => '22087',
        'city'   => 'Hamburg',
        'district' => 'Hohenfelde',
        'note'   => 'Beide Studios im Souterrain',
        // Kundenfeedback 24.11.2026: „Hohenfelde“ aus Überschriften streichen, stattdessen „in Alsternähe“
        'headline' => 'Mitten in Hamburg – in Alsternähe',
        'nearby' => 'Beide Studios sind im Souterrain. Restaurants, Cafés, Kiosk, Bäcker und das Szeneviertel „Lange Reihe“ sowie die Außenalster sind fußläufig erreichbar.',
        // Statischer Kartenausschnitt (OpenStreetMap-Kacheln, lokal gespeichert, kein externer Dienst). Kundenwunsch 24.11.2026
        'map'     => 'studios-karte',
        'map_alt' => 'Kartenausschnitt Hamburg: WhirlStudio am Mühlendamm 47 zwischen Außenalster, Lange Reihe und den U-Bahn-Stationen Uhlandstraße und Lübecker Straße',
        'map_credit' => '© OpenStreetMap-Mitwirkende',
        'map_credit_url' => 'https://www.openstreetmap.org/copyright',
        'maps'   =>'https://www.google.com/maps/search/?api=1&query=M%C3%BChlendamm+47%2C+22087+Hamburg',
    ],

    'times' => [
        'checkin'  => '17–22 Uhr',
        'checkout' => 'bis 10 Uhr',
        // Kurzform für den Zeitstempel im Design „fotoautomat“ (Check-in ab 17, Check-out bis 10)
        'stamp'    => '17:00 → 10:00',
    ],

    // Kundenfeedback 24.11.2026 (handschriftlich, Seite 1–4): bis zu 8 Personen für beide Studios, Aufpreis „ab der 5. Person“ entfällt.
    'capacity' => [
        'max'   => 8,
        'label' => 'bis zu 8 Personen',
    ],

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
        // TODO: Einzel-Codes je Studio aus dem Smoobu-Konto. Bis dahin der Kalender für alle Unterkünfte.
        'pretty' => null,
        'vibe'   => null,
    ],

    'tracking' => [
        'meta_pixel_id' => '1159790469712035', // Datensatz „WhirlStudio Website“ (Business-Portfolio Whirlstudio.Hamburg), angelegt 05.11.2026. Leer = Pixel lädt nicht.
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
    'trust' => [
        'title' => 'Auch auf Booking.com',
    ],

    // Hero-Fakten (Start- und Zielgruppenseiten): die drei Unterschiede zu Private Spas im Stundentakt.
    // Fakten aus perks/facts/studios. TODO: Kunde gibt Formulierung frei.
    'hero_facts' => ['Die ganze Nacht, Check-out bis 10 Uhr', 'Über 100 qm nur für euch', 'Eigene Getränke & Deko erlaubt'],

    'hero' => [
        'eyebrow' => 'Private Spa · Hamburg',
        // Titelbild der Startseite: LIC08659 (Nutzer 23.11.2026), vorher hero-party (Person im Whirlpool)
        'image'   => 'hero-ballons',
        'image_m' => 'hero-ballons-m', // Hochformat-Ausschnitt fürs Handy
        'image_alt' => 'Whirlpool mit blauer Beleuchtung, Kerzen, Herzballons an der Decke und vielen Ballons auf dem Boden',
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
            'lead'    => 'Überrasche deinen Lieblingsmenschen: ein romantisches Refugium für Zweisamkeit und Entspannung, mitten in Hamburg.',
            'hero_lead_short' => 'Ein romantisches Refugium für Zweisamkeit und Entspannung, mitten in Hamburg.', // Handy-Kurzfassung, Nutzer 18.11.2026
            // Bild aus „Whirlstudio Fotos 2“ Nr. 169 (Nutzer 18.11.2026)
            'image'   => 'romantik-pool',
            'image_alt' => 'Whirlpool mit Herzballon, Erdbeeren, Sekt und Kerzen',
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
            'hero_lead' => 'Whirlpool, XXL-Couch, große TVs und eine eigene Küche. Alles für einen unvergesslichen Abend mit bis zu 8 Personen',
            'hero_lead_short' => 'Whirlpool, XXL-Couch, große TVs und eigene Küche – für bis zu 8 Personen.', // Handy-Kurzfassung, Nutzer 18.11.2026
            // Mädelsabend-Motiv mit Silhouetten (Nutzer 18.11.2026): Abschnitt Startseite, „Warum WhirlStudio“ und Abschluss auf /gruppen
            'image'   => 'maedelsabend',
            'image_alt' => 'Wohnzimmer mit Ballons, Kerzen und Sekt – vier Frauen-Silhouetten feiern auf der Couch',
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
            'size'    => 'über 100 qm', // TODO: Portale nennen 100 m²
            'pool'    => 'Riesiger Whirlpool für 6 Personen', // Kundenfeedback 24.11.2026 (Hero-Fakt Studioseite)
            // Titelbild PRETTY: „Whirlstudio Fotos 2“ Nr. 19 (Nutzer 18.11.2026), vorher pretty-3 / pretty-1
            'hero'    => 'pretty-titel',
            'hero_m'  => 'pretty-titel-m', // Hochformat-Ausschnitt fürs Handy
            'card'    => 'pretty-pool-deko', // vorher pretty-1 (unscharf)
            // Neu zusammengestellt 23.11.2026 (Nutzer: mehr und bessere Fotos; pretty-1 raus, weil unscharf; pretty-titel zuerst).
            // Shooting „LIC…“ in voller Auflösung, dazu Tageslicht-Fotos pretty-2/-4 (alte Website) und ws-45/ws-60.
            // TODO Kunde: bestätigen, dass Massageliege, Bad (ws-45), Küche (ws-60) und Flur zu PRETTY gehören.
            'gallery' => [
                ['pretty-titel', 'Whirlpool im Studio PRETTY mit Ballons, Kerzen und Spiegelwand', 'Whirlpool'],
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
            // TODO: url führt nur auf die Bezirksseite Hohenfelde, nicht auf PRETTY. Direkten Booking.com-Link der Unterkunft vom Kunden holen.
            'review' => ['score' => '9,6', 'label' => 'Exceptional', 'count' => 12, 'source' => 'Booking.com', 'url' => 'https://www.booking.com/district/de/hamburg/hohenfelde.de.html', 'date' => '02.11.2026'],
        ],
        'vibe' => [
            'slug'    => 'vibe',
            'name'    => 'VIBE',
            'tagline' => '… für alle, die es anders mögen',
            'size'    => 'über 100 qm', // TODO: Portale nennen 110 m²
            'pool'    => 'Riesiger Whirlpool für 6 Personen', // Kundenfeedback 24.11.2026 (Hero-Fakt Studioseite)
            // Titelbild und Galerie erweitert 23.11.2026 (Shooting „LIC…“), vorher Titel ws-13 / ws-07
            'hero'    => 'vibe-pool-deko',
            'hero_m'  => 'vibe-pool-deko-m',
            'card'    => 'vibe-karte', // Studio-Karte Startseite: LIC09014 (Nutzer 23.11.2026), vorher ws-15
            'gallery' => [
                ['vibe-pool-deko', 'Whirlpool mit Herzballon, Kerzen und Kamin-Bild auf dem TV im Studio VIBE', 'Whirlpool'],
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
            'review' => null, // TODO: Booking 5,3 (3) vs. Airbnb 5,0/5 (6) – Kunde entscheidet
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

    'faq' => [
        // FAQ-Änderungen „personen“, „ankunft“, „party“, „parken“, „anreise“: Kundenfeedback 24.11.2026
        'personen'    => ['q' => 'Für wie viele Personen kann ich buchen?', 'a' => 'Beide Studios sind für bis zu 8 Personen buchbar. Es gibt Preise für 2 Personen und für bis zu 8 Personen – alle Preise findet ihr unter „Preise“.'],
        'fruehstueck' => ['q' => 'Ist Frühstück inklusive?', 'a' => 'Nein. Im Übernachtungspreis ist kein Frühstück inbegriffen, und es kann auch nicht extra gebucht werden. In fußläufiger Umgebung gibt es Restaurants und Cafés – euer Gästebetreuer berät euch gerne.'],
        'ankunft'     => ['q' => 'Wie läuft die Ankunft?', 'a' => 'Check-in ist von 17 bis 22 Uhr, Check-out bis 10 Uhr am Folgetag. An- und Abreisetag gelten als ein Tag. Alles Weitere zur Ankunft klären wir per WhatsApp: Bitte teilt uns einen Tag vorher eure Ankunftszeit mit. Kommt es am Anreisetag zu Verzögerungen, gebt uns bitte ebenfalls kurz Bescheid. Beim Check-in legen alle Gäste gemeinsam ihren Personalausweis vor. Danach gibt es eine kurze Einweisung und den Schlüssel. Auf Wunsch ist auch eine Anreise ohne persönlichen Check-in möglich.'],
        'zahlung'     => ['q' => 'Wie bezahle ich?', 'a' => 'Nach der Buchung erhaltet ihr innerhalb von 24 Stunden eine Buchungsbestätigung und die Rechnung per E-Mail. Die Rechnung ist kurzfristig zu begleichen. Barzahlungen werden nicht akzeptiert.'], // TODO: Zahlungsarten
        'storno'      => ['q' => 'Kann ich stornieren?', 'a' => 'Buchungen sind nicht kostenfrei stornierbar (AGB § 4).'],
        'inklusive'   => ['q' => 'Was ist im Preis inklusive?', 'a' => 'Die Nutzung des Whirlpools, Handtücher und Bettwäsche, Kaffee und Tee sowie die normale Endreinigung. Alle Preise inkl. 7 % MwSt. und Hamburger Touristensteuer.'],
        'getraenke'   => ['q' => 'Dürfen wir eigene Getränke mitbringen?', 'a' => 'Ja. Es gibt keine Getränkekarte und keine Getränkepauschale. Gläser, Geschirr und eine Kaffeemaschine sind vorhanden.'],
        'deko'        => ['q' => 'Dürfen wir dekorieren?', 'a' => 'Ja, dekoriert gern nach euren Wünschen. Bitte gebt nichts ins Whirlpool-Wasser – also auch keine Rosenblätter.'],
        'reinigung'   => ['q' => 'Was gilt bei der Endreinigung?', 'a' => 'Die normale Endreinigung ist im Übernachtungspreis inbegriffen. Bitte hinterlasst insbesondere die Küche und den Whirlpool in einem ordentlichen Zustand. Bei Verschmutzungen über das normale Maß hinaus berechnen wir pro Reinigungsstunde 50 € sowie die anfallenden Kosten externer Dienstleister. Entstehende Mietausfälle stellen wir zu 100 % in Rechnung, zuzüglich der Kosten einer externen Unterbringung der Folgegäste sowie aller weiteren Kosten. Zusätzlich erheben wir eine Bearbeitungspauschale von 100 €. Mehr dazu in den AGB.'],
        'hygiene'     => ['q' => 'Wie sauber ist der Whirlpool?', 'a' => 'Für jede neue Buchung wird der Whirlpool aufwendig desinfiziert und neu mit Frischwasser befüllt. Bitte vor der Nutzung duschen und keine Zusätze wie Shampoo, Badezusätze oder Rosenblätter ins Wasser geben.'],
        'hunde'       => ['q' => 'Dürfen Hunde mit?', 'a' => 'Nein. Das Mitbringen von Hunden oder anderen Haustieren ist nicht gestattet.'],
        'party'       => ['q' => 'Dürfen wir Besuch haben oder feiern?', 'a' => 'Feiern ist ausdrücklich erlaubt – nur bitte nicht laut. Nehmt Rücksicht auf die Nachbarn und haltet die Ruhezeiten ein. Die Studios betreten dürfen nur die in der Buchung angegebenen Gäste (bis zu 8 Personen).'],
        'alter'       => ['q' => 'Ab welchem Alter kann ich buchen?', 'a' => 'Wir akzeptieren Gäste ab 18 Jahren.'],
        'parken'      => ['q' => 'Wo kann ich parken?', 'a' => 'Wir haben keine eigenen Parkplätze am Haus. Kostenpflichtige öffentliche Parkplätze findet ihr direkt an der Straße.'],
        'anreise'     => ['q' => 'Ist die Anreise per U-Bahn möglich?', 'a' => 'Ja. Beide Studios sind von zwei U-Bahn-Stationen fußläufig in ca. 5 Minuten erreichbar: U1 Lübecker Straße und U3 Uhlandstraße.'],
    ],

    // Landingpage: Überschrift je Anzeige über ?anlass=… TODO: Kunde gibt Texte frei.
    'occasions' => [
        'default'      => ['title' => 'Eure Nacht mit eigenem Whirlpool', 'lead' => 'Übernachtung in einem Private Spa – mitten in Hamburg.'],
        'geburtstag'   => ['title' => 'Das perfekte Geschenk zum Birthday', 'lead' => 'Überrasche deinen Lieblingsmenschen mit einer Nacht mit eigenem Whirlpool.'],
        'jahrestag'    => ['title' => 'Euer Jahrestag mit eigenem Whirlpool', 'lead' => 'Zweisamkeit und Entspannung – mitten in Hamburg.'],
        'antrag'       => ['title' => 'Ein Antrag, den ihr nie vergesst', 'lead' => 'Ein romantisches Refugium mit eigenem Whirlpool – mitten in Hamburg.'],
        'auszeit'      => ['title' => 'Eine Nacht nur für euch zwei', 'lead' => 'Die spontane Kinderauszeit mit eigenem Whirlpool – mitten in Hamburg.'],
        'maedelsabend' => ['title' => 'Euer Mädelsabend mit eigenem Whirlpool', 'lead' => 'Bis zu 8 Personen, ein Private Spa nur für euch – mitten in Hamburg.'],
    ],

    // Abschluss der Startseite. Zielgruppen- und Studioseiten nutzen die passende Überschrift aus 'occasions'.
    // TODO: Kunde gibt Texte frei (Feedback Kritik 11.11.2026: „Birthday“ / „Wellness-Übernachtungs-Abenteuer“ wirken holprig).
    'closing' => [
        'eyebrow' => 'Das perfekte Geschenk zum Birthday',
        'title'   => 'Buche dein Wellness-Übernachtungs-Abenteuer',
    ],

    // Footer-Satz unter dem Logo. TODO: Kunde gibt Text frei.
    'footer_tagline' => 'Erlebe Hamburg – buche dein Wellness-Übernachtungs-Abenteuer.',

    // Hausregeln unter dem Kalender am 18.11.2026 auf Nutzerwunsch entfernt (stehen weiter in AGB und FAQ „party“).

    // Wird derzeit nirgends angezeigt. Seit 24.11.2026 laut Kunde: Feiern erlaubt, nur nicht laut.
    'house_note' => 'Feiern ist erlaubt – nur bitte nicht laut. Die Ruhezeiten sind einzuhalten.',
];
