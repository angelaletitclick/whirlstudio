<?php
require __DIR__ . '/inc/bootstrap.php';
$title = 'Impressum';
$path = '/impressum';
// Angaben von der alten whirlstudio.de/impressum, an § 5 DDG / § 18 MStV angepasst (Nutzer 23.11.2026).
// Telefon erscheint nur, wenn in content.php eine Nummer steht (Nutzer möchte evtl. keine veröffentlichen).
// TODO Kunde: Ist DE250776034 die USt-IdNr.? (Format DE + 9 Ziffern = USt-IdNr.; eine Wirtschafts-IdNr. hätte zusätzlich „-00001“.)
// TODO Kunde: rechtlich prüfen lassen (keine Rechtsberatung).
$ct = $C['contact'];
ob_start(); ?>
<h2>Angaben gemäß § 5 DDG</h2>
<p>WhirlStudio<br>Inhaber: Tim Beuermann<br>Alstertwiete 1a<br>20099 Hamburg</p>

<h2>Kontakt</h2>
<p><?php if ($ct['email']): ?>E-Mail: <a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a><?php endif; ?>
<?php if ($ct['phone_display']): ?><br>Telefon: <?= tel_link('Impressum Telefon') ?><?php endif; ?></p>

<h2>Umsatzsteuer-ID</h2>
<p>Umsatzsteuer-Identifikationsnummer gemäß § 27a Umsatzsteuergesetz: DE250776034</p>

<h2>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h2>
<p>Tim Beuermann, Alstertwiete 1a, 20099 Hamburg</p>

<h2>Verbraucherstreitbeilegung</h2>
<p>Wir sind nicht bereit und nicht verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>

<h2>Haftung für Links</h2>
<p>Unsere Website enthält Links zu externen Websites Dritter, auf deren Inhalte wir keinen Einfluss haben. Für die Inhalte der verlinkten Seiten ist stets der jeweilige Anbieter oder Betreiber verantwortlich. Bei Bekanntwerden von Rechtsverletzungen entfernen wir derartige Links umgehend.</p>

<h2>Urheberrecht</h2>
<p>Die Rechte an sämtlichen Bildern, Videos sowie anderen Inhalten dieser Website liegen bei Tim Beuermann. Inhalte und Werke Dritter sind als solche gekennzeichnet. Eine Verwendung ohne vorherige Zustimmung ist nicht gestattet.</p>
<?php $body = ob_get_clean();
require __DIR__ . '/inc/layout/legal.php';
