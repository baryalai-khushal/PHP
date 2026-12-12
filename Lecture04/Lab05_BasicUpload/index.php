<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('BasicUpload');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['txt'=>'text/plain','pdf'=>'application/pdf'],2097152,[],false,true); ?>
<?php pageFooter(); ?>
