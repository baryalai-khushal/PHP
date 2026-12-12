<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('ImageUpload');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png'],2097152,[],false,true); ?>
<?php pageFooter(); ?>
