<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('PdfUpload');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['pdf'=>'application/pdf'],2097152,['student_id'],false,true); ?>
<?php pageFooter(); ?>
