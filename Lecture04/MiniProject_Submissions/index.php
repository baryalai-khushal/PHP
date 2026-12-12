<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('MiniProject_Submissions');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['pdf'=>'application/pdf'],2097152,['student_id', 'name', 'subject'],false,true); ?>
<?php pageFooter(); ?>
