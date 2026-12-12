<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Session values');
?>
<p>Name: <?= e($_SESSION['student_name']??'Not set') ?></p><p>Department: <?= e($_SESSION['department']??'Not set') ?></p><a href="index.php">Update values</a>
<?php pageFooter(); ?>
