<?php
require __DIR__ . '/inc/bootstrap.php';
$title = t('terms_title');
$path = '/agb';
// Am 23.11.2026 an die Website angepasst (siehe Kommentar in inc/legal/agb.html). TODO Kunde: rechtlich prüfen lassen.
$body = file_get_contents(__DIR__ . '/inc/legal/agb.html');
require __DIR__ . '/inc/layout/legal.php';
