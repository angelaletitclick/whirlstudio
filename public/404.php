<?php
require_once __DIR__ . '/inc/bootstrap.php';
http_response_code(404);
$title = t('nf_title');
$path = '/404';
$de_only = false;
ob_start(); ?>
<p><?= e(t('nf_text')) ?></p>
<p class="btns"><a class="btn btn--line" href="<?= e(url('/')) ?>"><?= e(t('nf_home')) ?></a> <?= book_btn('404') ?></p>
<?php $body = ob_get_clean();
require __DIR__ . '/inc/layout/legal.php';
