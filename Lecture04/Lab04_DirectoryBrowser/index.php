<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('DirectoryBrowser');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['txt'=>'text/plain'],2097152,[],false,false); ?>
<?php pageFooter(); ?>
