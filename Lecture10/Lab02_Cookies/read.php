<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Read language cookie');
?>
<p>Language: <?= e($_COOKIE['homework_language']??'Not set') ?></p><a href="index.php">Change or delete cookie</a>
<?php pageFooter(); ?>
