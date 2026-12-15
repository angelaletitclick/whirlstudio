# WhirlStudio Hamburg – Website

PHP-Website ohne Framework und ohne Build-Schritt. Hosting: IONOS-Webspace (Apache). Der Ordner `public/` ist der Webroot.

## Regeln
- Keine Texte, Zahlen, Bewertungen oder Ausstattung erfinden. Einzige Quelle ist `public/inc/content.php`. Offenes steht dort als `TODO`.
- Preise, Zeiten und Telefonnummer nie direkt in Templates schreiben.
- Jede Ausgabe läuft über `e()` (htmlspecialchars).
- Jeder Button mit Buchungsziel läuft über `book_btn($trackLabel, $href)` (setzt `data-track="InitiateCheckout"`, `data-label`, Klasse `btn--book`). Text überall gleich aus `$C['book_label']` („Termin buchen“), Farbe überall gleich (`--book`, Standard `--accent`). In keinem Design umfärben. `btn--book` ist der einzige gefüllte Button; alle anderen sind `btn--line`/`btn--ghost` (Umriss in Schriftfarbe), damit Buchen heraussticht (Nutzer 12.11.2026).
- Keine Telefonnummer und keine Telefon-Buttons auf der Website (Nutzer 23.11.2026). Kontakt per E-Mail über `mail_link()` (setzt `data-track="Contact"`) und per WhatsApp (siehe unten). WhatsApp-Kontakt über `wa_link()` (Nutzer 25.11.2026, `data-track="Contact"`, Nummer in `$C['contact']['whatsapp']`, wird nicht als Text angezeigt): Footer, FAQ, Preise, Kalender-Box.
- Smoobu-Kalender lädt sofort, ohne Einwilligung (Nutzer 23.11.2026). Meta Pixel und Google Tag Manager (Container `GTM-NHTRJHM5`, nicht die Google-Tag-ID `GTM-ML8SZKDH`; `$C['tracking']['gtm_id']`, seit 10.12.2026) laden nur nach Einwilligung („Alle akzeptieren“); im GTM laufen Google Analytics 4 und Google Ads (Datenschutz Abschnitte 6–8), Consent Mode v2 wird beim Laden auf „granted“ gesetzt; Events gehen zusätzlich als `dataLayer.push`. Instagram-Reels (`parts/reels.php`, über dem Footer auf jeder Seite außer Rechtsseiten, Links in `$C['reels']`) laden nach Einwilligung oder per Klick auf „Reels anzeigen“ (Zwei-Klick). Logik in `assets/js/main.js`. Keine weiteren Dienste ohne Consent und ohne Eintrag in `datenschutz.php`.
- Keine externen Fonts oder CDNs. Die Schriften liegen unter `public/assets/fonts`.
- Genau zwei Schriften (Barlow Condensed für Überschriften, wie im Logo; DM Sans für Text; seit 18.11.2026; je `latin` + `latin-ext` für Türkisch, Kyrillisch gibt es für beide nicht, Russisch fällt auf Systemschriften zurück) und fünf Größen (`--fs-1` … `--fs-3`, `--fs-0`, `--fs-s` in `base.css`). Keine neuen Größen einführen.
- Keine Zugangsdaten im Repo.
- Anrede überall „ihr/euch“, auch in der Datenschutzerklärung (einzige Ausnahme: Hero-Untertitel der Heiratsantrag-Seite mit „du“, Nutzer 15.12.2026); Flächen als „m²“, nie „qm“ (Nutzer 14.12.2026).
- Sprachen (Nutzer 03.12.2026): Deutsch (ohne Präfix), Englisch `/en/`, Türkisch `/tr/`, Russisch `/ru/`. `content.php` bleibt die deutsche Quelle; `inc/lang/<code>.php` überschreibt nur Texte (gleiche Schlüssel, Listen gleich lang und gleich sortiert). Neuer Text = deutsch in `content.php` UND in allen drei Sprachdateien. Oberflächentexte der Templates stehen in `$C['ui']` und laufen über `t()` (bzw. `th()` mit HTML-Platzhaltern); Raumnamen über `room()`. Interne Links immer über `url()`, Sprachwechsel über `lang_url()`. Tracking-Labels und `data-view` bleiben deutsch (`$C_DE`). Rechtstexte (Impressum, Datenschutz, AGB) gibt es nur auf Deutsch, mit Hinweis in der jeweiligen Sprache.
- Sprachwahl: nur Umschalter mit Flagge oben rechts (`assets/flags/*.svg`), kein Dialog beim ersten Besuch (entfernt auf Nutzerwunsch 08.12.2026). Wahl in `localStorage` `ws_lang` (in `datenschutz.php` erwähnt).

## Struktur
- `public/inc/bootstrap.php`: Konfiguration (`STAGING`, `DESIGN_SWITCH`), Helfer `e()`, `hl()`, `hero_lead()`, `img()`, `book_btn()`, `mail_link()`, `part()`
- `public/inc/content.php`: alle Inhalte
- FAQ: Fragen in `faq`, Themen in `faq_groups` (ui-Schlüssel => FAQ-Schlüssel), Startseite nebeneinander, `/fragen` je Thema ein Abschnitt. Fragen sind Überschriften (h3, in Gruppen h4 unter h3).
- `public/inc/images.php`: wird automatisch erzeugt (siehe unten)
- `public/inc/parts/*`: Bausteine; `public/inc/layout/*`: Kopf, Fuß, Rechtsseiten
- Seiten: `index.php`, `studio.php` (bedient `/pretty` und `/vibe`), `zielgruppe.php` (bedient `/paare` und `/gruppen`), `buchen.php` (Landingpage, `?anlass=`), `fragen.php` (`/fragen`, alle FAQ nach `faq_groups`), `anlass.php` (bedient alle `/<x>-hamburg`), Rechtsseiten
- SEO-Fahrplan 12/2026 (Branch `seo-ki-fahrplan`):
  - Anlassseiten stehen in `content.php` → `landings`. Online, verlinkt (Menü, Footer, /paare bzw. /gruppen) und in der Sitemap erst mit `'live' => true`, vorher nur Vorschau `?vorschau=1` mit noindex. Platzhalter `{price_week}` usw. statt Preisen im Text.
  - Wege zu den Anlassseiten (sobald live): Menü (`menu`), Footer „Entdecken“, „Passend dazu“ auf /paare und /gruppen, Anlass-Kapseln (Feld `chip` = deutscher Kapseltext, `occasion_links()`) auf Startseite, /paare und /gruppen, Startseiten-Abschnitt „Eure Anlässe“ (`parts/occasion-cards.php`, Bildkarten mit dem Titelbild). Silhouetten-Titelbilder (Nutzer 14.12.2026) mit `hero_dim => true` stärker abdunkeln.
  - Lokal (`php -S`, `LOCAL_PREVIEW` in `bootstrap.php`) werden Entwürfe wie freigegeben verlinkt und öffnen ohne `?vorschau=1` (noindex, nicht in der Sitemap). Auf IONOS gilt nur `live`.
  - Andere Sprachen über `inc/lang/<code>.php` → `landings` → slug (nur Texte, Bildlisten als `[1 => Alt]`); fehlt der Eintrag, 404 in der Sprache und keine hreflang-Links. Seit 14.12.2026 (Nutzer) alle Entwürfe in EN/TR/RU übersetzt (15.12.2026 sechster Entwurf `jahrestag-hamburg`); neuer Anlasstext = DE + alle drei Sprachen. Adressen bleiben deutsch (`/en/geburtstag-hamburg`).
  - `sitemap.php` (über `/sitemap.xml`) und `robots.txt` liegen im Repo; die Sitemap entsteht aus `content.php`.
  - Strukturierte Daten in `inc/schema.php` (Unternehmen, beide Studios als `Apartment`, Angebote, Seite, Brotkrumen); FAQPage über `faq_schema()`, höchstens einmal pro Seite. Kein `aggregateRating` (eigene Bewertungen wertet Google nicht), keine Telefonnummer, `geo` aus `address.geo`. Preise im Schema aus allen `prices.groups`.
  - Seiten geben `crumb` (Brotkrumen-Name) und auf Studioseiten `about` an `page_start()`.
- Design: nur noch `bunt` (`assets/css/theme-bunt.css` für Farben, auf Basis von `base.css`). Alle Testdesigns (editorial, flamingo, lagune, showa, bordeaux, rosasee, impeccable, fotoautomat, bunt-poliert, salon, atelier, nocturne) und ihre Schriften wurden am 18.11.2026 auf Nutzerwunsch gelöscht; sie liegen in der Git-Historie. `DESIGN_SWITCH = false`.
- Bewegung „flippig“ (Nutzer 18.11.2026): federnde Einblendungen, Hero-Überschrift Wort für Wort, wackelnder Buchungs-Button; Block am Ende von `base.css`, Logik in `main.js`. Nur bei `prefers-reduced-motion: no-preference`.
- Schlüsselwörter (Whirlpool, Private Spa, privates Spa …) werden über `hl()` hervorgehoben: auf Fotos/Dunkel Sonnengelb, auf Hell gelber Marker. Für Überschriften, Hero-Zeilen und Abschnittstitel `hl()` statt `e()` verwenden (escapt selbst).
- Hero-Untertitel höchstens zwei Zeilen: `hero_lead($lang, $kurz)`; bis 820 px Breite erscheint die Kurzfassung (`lead_short` / `hero_lead_short` in `content.php`), sonst verkleinert `main.js` die Schrift.
- Titelbilder: Startseite `hero-sprudel` (Foto vom Nutzer 25.11.2026, vorher `hero-funken`, `hero-kuss`, `hero-drag`, `hero-ballons`/LIC08659); Intro-Bilder Startseite `intro-drag-pool` und `intro-schlafzimmer`, /paare `paare-hero`, /gruppen `maedelsabend`, PRETTY `pretty-titel`, VIBE `vibe-pool-deko` (je mit `-m` Hochformat fürs Handy). Alle Heros haben einen leichten schwarzen Verlauf + Vignette (`.hero .hero__bg::after` am Ende von `base.css`).

## Befehle
- Lokal starten: `php -S localhost:8000 -t public tools/router.php`
- Bilder neu erzeugen: `python -I tools/build_images.py "<Fotoordner>" public/img`, danach `python -I tools/build_manifest.py public/img public/inc/images.php`
- Ohne Python: Fotos lassen sich auch mit PHP-GD umwandeln (`php -d extension=gd`), WebP in 800/1400/2200 px plus Hochformat `-m` fürs Handy; Einträge danach von Hand in `public/inc/images.php`. Originale nie in den Chat ziehen (36-MB-Fotos haben am 18.11.2026 die Sitzung abstürzen lassen), sondern den Ordnerpfad nennen.
- Gästebewertungen (`parts/guest-reviews.php`, Nutzer 03.12.2026): Startseite alle als Slider, Studioseiten nur die des Studios als Raster. Ohne Sterne. EN/TR/RU zeigen Übersetzungen aus `inc/lang/*.php` mit Hinweis „Übersetzt aus dem Deutschen“. Nur gute Bewertungen ohne Kritik, wörtlich, aus `$C['guest_reviews']`. Booking-Hinweis im Footer auf allen Seiten.
- Footer: Instagram von WhirlStudio unter „Kontakt“, Kooperationen unter „Partner“ (`$C['partners']`, derzeit nur @juliawondershow). Credits an Fotos (`credit_link()`) öffnen das Instagram-Profil in neuem Tab.
