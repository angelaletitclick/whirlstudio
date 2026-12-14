<?php
require __DIR__ . '/inc/bootstrap.php';
$title = t('privacy_title');
$path = '/datenschutz';
// Mindestfassung (Nutzer 23.11.2026), erstellt nach den tatsächlich eingesetzten Diensten:
// IONOS-Hosting, Server-Logfiles, localStorage (ws_consent, ws_src, ws_lang seit 03.12.2026), Meta Pixel mit Einwilligung, Google Tag Manager mit Google Analytics und Google Ads, alles mit Einwilligung (seit 10.12.2026),
// Smoobu-Kalender ohne Einwilligung (seit 23.11.2026), Instagram-Reels mit Einwilligung/Zwei-Klick, Google-Maps-Link, E-Mail, WhatsApp-Link seit 25.11.2026 (Nummer wird nicht angezeigt).
// TODO Kunde: rechtlich prüfen lassen (keine Rechtsberatung). Bei neuen Diensten hier ergänzen.
ob_start(); ?>
<p>Stand: November 2026</p>

<h2>1. Verantwortlicher</h2>
<p>WhirlStudio<br>Tim Beuermann<br>Alstertwiete 1a<br>20099 Hamburg<br>
<?php if ($C['contact']['email']): ?>E-Mail: <a href="mailto:<?= e($C['contact']['email']) ?>"><?= e($C['contact']['email']) ?></a><?php endif; ?></p>
<p>Ein Datenschutzbeauftragter ist nicht benannt, da keine gesetzliche Pflicht dazu besteht.</p>

<h2>2. Hosting und Server-Logfiles</h2>
<p>Diese Website wird bei der IONOS SE, Elgendorfer Str. 57, 56410 Montabaur, gehostet. Beim Aufruf der Website speichert der Server automatisch Informationen, die dein Browser übermittelt: IP-Adresse, Datum und Uhrzeit, aufgerufene Seite, Referrer-URL, Browsertyp und Betriebssystem. Diese Daten sind technisch nötig, um die Website auszuliefern und ihre Sicherheit zu gewährleisten. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse an einem sicheren und stabilen Betrieb). Die Logfiles werden nach Ablauf der von IONOS vorgesehenen Frist automatisch gelöscht. Mit IONOS besteht ein Vertrag zur Auftragsverarbeitung (Art. 28 DSGVO).</p>
<p>Die Website wird verschlüsselt per HTTPS übertragen. Schriften und Bilder werden von unserem eigenen Server geladen, nicht von Drittanbietern.</p>

<h2>3. Speicherung im Browser (Cookie-Einstellungen)</h2>
<p>Wir setzen selbst keine Cookies. Damit wir deine Entscheidung im Cookie-Banner nicht bei jedem Besuch erneut abfragen müssen, speichern wir sie im lokalen Speicher deines Browsers (Eintrag <code>ws_consent</code>). Das ist technisch erforderlich (§ 25 Abs. 2 Nr. 2 TDDDG, Art. 6 Abs. 1 lit. f DSGVO). Nur wenn du einwilligst, speichern wir zusätzlich, über welche Anzeige oder Kampagne du gekommen bist (Eintrag <code>ws_src</code>, z. B. UTM-Parameter), um den Erfolg unserer Werbung zu messen (§ 25 Abs. 1 TDDDG, Art. 6 Abs. 1 lit. a DSGVO).</p>
<p>Wenn du eine Sprache auswählst, speichern wir diese Wahl ebenfalls im lokalen Speicher deines Browsers (Eintrag <code>ws_lang</code>), damit die Seite beim nächsten Besuch gleich in deiner Sprache erscheint. Auch das ist technisch erforderlich, weil du diese Funktion selbst auswählst (§ 25 Abs. 2 Nr. 2 TDDDG, Art. 6 Abs. 1 lit. f DSGVO).</p>
<p>Du kannst deine Einwilligung jederzeit mit Wirkung für die Zukunft ändern oder widerrufen:</p>
<p><button type="button" class="btn btn--line" data-consent-open>Cookie-Einstellungen öffnen</button></p>
<p>Die Einträge kannst du außerdem jederzeit über die Einstellungen deines Browsers löschen.</p>

<h2 id="smoobu">4. Buchungskalender (Smoobu)</h2>
<p>Für Buchungen nutzen wir den Buchungskalender der Smoobu GmbH. Der Kalender wird auf den Buchungsseiten direkt geladen, damit du freie Termine sehen und buchen kannst. Dabei wird deine IP-Adresse an Smoobu übertragen; außerdem lädt der Kalender ein Hilfsskript zur Größenanpassung vom Dienst cdnjs (Cloudflare, Inc.), der dadurch ebenfalls deine IP-Adresse erhält. Smoobu kann im Kalender eigene Cookies oder ähnliche Techniken einsetzen, soweit sie für die Buchung technisch erforderlich sind. Rechtsgrundlage ist unser berechtigtes Interesse an einer einfachen Online-Buchung sowie die Anbahnung eines Vertrags (Art. 6 Abs. 1 lit. f und lit. b DSGVO, § 25 Abs. 2 Nr. 2 TDDDG).</p>
<p>Wenn du über den Kalender buchst, verarbeiten wir die dort eingegebenen Daten (z. B. Name, Kontaktdaten, Reisedaten, Zahlungsangaben) zur Durchführung des Vertrags bzw. vorvertraglicher Maßnahmen (Art. 6 Abs. 1 lit. b DSGVO) und zur Erfüllung gesetzlicher Aufbewahrungspflichten (Art. 6 Abs. 1 lit. c DSGVO). Smoobu verarbeitet diese Daten in unserem Auftrag. Weitere Informationen findest du in der Datenschutzerklärung von Smoobu auf <a href="https://www.smoobu.com" target="_blank" rel="noopener">smoobu.com</a>.</p>
<p>Alternativ kannst du den Kalender über den Button „<?= e($C_DE['book_label']) ?>“ direkt bei Smoobu in einem neuen Fenster öffnen.</p>

<h2>5. Meta Pixel</h2>
<p>Nur mit deiner Einwilligung setzen wir den Meta Pixel der Meta Platforms Ireland Limited, Merrion Road, Dublin 4, D04 X2K5, Irland, ein. Damit messen wir, ob Besucher über unsere Anzeigen auf Facebook und Instagram kommen und z. B. den Buchungskalender öffnen oder uns eine E-Mail schreiben. Dabei werden u. a. deine IP-Adresse, Geräte- und Browserinformationen, die besuchten Seiten und diese Aktionen an Meta übertragen. Meta kann die Daten mit deinem Facebook- oder Instagram-Konto verknüpfen und auch für eigene Zwecke nutzen. Eine Übertragung in die USA ist möglich; Meta ist nach dem EU-US Data Privacy Framework zertifiziert.</p>
<p>Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Für die gemeinsame Verarbeitung mit Meta besteht eine Vereinbarung nach Art. 26 DSGVO. Mehr in der <a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener">Datenschutzrichtlinie von Meta</a>.</p>

<h2 id="gtm">6. Google Tag Manager</h2>
<p>Nur mit deiner Einwilligung setzen wir den Google Tag Manager der Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland, ein. Der Tag Manager ist ein Werkzeug, mit dem wir Mess- und Werbedienste auf unserer Website verwalten. Über ihn laden wir Google Analytics und Google Ads (siehe unten), nur wenn du eingewilligt hast. Beim Laden erhält Google u. a. deine IP-Adresse sowie Geräte- und Browserinformationen. Eine Übertragung in die USA ist möglich; Google ist nach dem EU-US Data Privacy Framework zertifiziert.</p>
<p>Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Mehr in der <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Datenschutzerklärung von Google</a>.</p>

<h2 id="analytics">7. Google Analytics</h2>
<p>Nur mit deiner Einwilligung nutzen wir Google Analytics 4 der Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland. Damit erfahren wir, wie Besucher unsere Website nutzen, z. B. welche Seiten aufgerufen werden, wie lange jemand bleibt, über welche Quelle er kommt und ob der Buchungskalender geöffnet wird. Dazu setzt Google Cookies bzw. speichert Kennungen in deinem Browser und verarbeitet u. a. deine IP-Adresse, Geräte- und Browserinformationen, ungefähren Standort (Land, Region) und dein Nutzungsverhalten. IP-Adressen werden von Google Analytics 4 nicht gespeichert. Die Auswertungen erhalten wir nur zusammengefasst, nicht zu einzelnen Personen. Eine Übertragung in die USA ist möglich; Google ist nach dem EU-US Data Privacy Framework zertifiziert. Google verarbeitet die Daten in unserem Auftrag (Auftragsverarbeitungsvertrag nach Art. 28 DSGVO).</p>
<p>Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Mehr in der <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Datenschutzerklärung von Google</a>.</p>

<h2 id="google-ads">8. Google Ads</h2>
<p>Nur mit deiner Einwilligung nutzen wir Google Ads der Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland. Damit messen wir, ob Besucher über unsere Anzeigen bei Google zu uns kommen und danach z. B. den Buchungskalender öffnen oder uns schreiben (Conversion-Tracking). Dazu setzt Google Cookies bzw. speichert Kennungen in deinem Browser und verarbeitet u. a. deine IP-Adresse, Geräte- und Browserinformationen, die besuchten Seiten und diese Aktionen. Google kann die Daten mit deinem Google-Konto verknüpfen und nutzen, um dir passende Anzeigen zu zeigen. Eine Übertragung in die USA ist möglich; Google ist nach dem EU-US Data Privacy Framework zertifiziert.</p>
<p>Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Mehr in der <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Datenschutzerklärung von Google</a> und unter <a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener">Wie Google Werbung nutzt</a>.</p>

<h2 id="instagram">9. Instagram-Reels</h2>
<p>Am Ende vieler Seiten zeigen wir Videos (Reels) aus unserem Instagram-Kanal. Anbieter ist die Meta Platforms Ireland Limited, Merrion Road, Dublin 4, D04 X2K5, Irland. Die Reels werden erst geladen, wenn du im Cookie-Banner „Alle akzeptieren“ wählst oder auf „Reels anzeigen“ klickst. Vorher werden keine Daten an Meta übertragen. Beim Laden erhält Meta u. a. deine IP-Adresse, Geräte- und Browserinformationen und die besuchte Seite; Meta kann Cookies setzen und die Daten mit deinem Instagram- oder Facebook-Konto verknüpfen. Eine Übertragung in die USA ist möglich; Meta ist nach dem EU-US Data Privacy Framework zertifiziert. Rechtsgrundlage ist deine Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Mehr in der <a href="https://www.facebook.com/privacy/policy/" target="_blank" rel="noopener">Datenschutzrichtlinie von Meta</a>.</p>

<h2>10. Google Maps</h2>
<p>Auf unserer Website gibt es nur einen Link zu Google Maps. Es werden keine Karten eingebunden. Erst wenn du auf den Link klickst, wirst du zu Google weitergeleitet; dort gelten die Datenschutzbestimmungen von Google.</p>

<h2>11. Kontakt per E-Mail und WhatsApp</h2>
<p>Wenn du uns schreibst, verarbeiten wir deine Angaben (z. B. Name, E-Mail-Adresse, Anliegen), um deine Anfrage zu beantworten. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO, wenn es um eine Buchung geht, sonst Art. 6 Abs. 1 lit. f DSGVO. Wir löschen die Daten, wenn sie nicht mehr benötigt werden und keine gesetzlichen Aufbewahrungspflichten bestehen.</p>
<p>Für WhatsApp verlinken wir nur auf den Dienst (wa.me). Beim Laden unserer Seiten werden keine Daten an WhatsApp übertragen. Erst wenn du den Link anklickst und uns schreibst, verarbeitet die WhatsApp Ireland Limited, Merrion Road, Dublin 4, D04 X2K5, Irland, deine Daten (z. B. Telefonnummer, Nachrichteninhalte, Metadaten), auch in den USA. Es gelten die Datenschutzhinweise von WhatsApp. Wenn du das nicht möchtest, schreib uns lieber per E-Mail.</p>

<h2>12. Deine Rechte</h2>
<p>Du hast das Recht auf Auskunft (Art. 15 DSGVO), Berichtigung (Art. 16), Löschung (Art. 17), Einschränkung der Verarbeitung (Art. 18), Datenübertragbarkeit (Art. 20) und Widerspruch gegen Verarbeitungen auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO (Art. 21). Eine erteilte Einwilligung kannst du jederzeit mit Wirkung für die Zukunft widerrufen (Art. 7 Abs. 3 DSGVO). Eine kurze Nachricht an die oben genannten Kontaktdaten genügt.</p>
<p>Außerdem kannst du dich bei einer Datenschutz-Aufsichtsbehörde beschweren, zum Beispiel beim Hamburgischen Beauftragten für Datenschutz und Informationsfreiheit, Ludwig-Erhard-Str. 22, 20459 Hamburg.</p>
<?php $body = ob_get_clean();
require __DIR__ . '/inc/layout/legal.php';
