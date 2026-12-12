<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('FileManager');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['pdf'=>'application/pdf','txt'=>'text/plain'],2097152,[],true,true); ?>
<?php pageFooter(); ?>
