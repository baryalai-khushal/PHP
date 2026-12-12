<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$number=7; $rows=[]; for($i=1;$i<=10;$i++) $rows[]=[$number.' × '.$i,$number*$i];
pageHeader('Multiplication table');
?>
<?php table(['Expression','Result'],$rows); ?>
<?php pageFooter(); ?>
