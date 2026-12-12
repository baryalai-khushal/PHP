<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Assignment');
?>
<?php require __DIR__.'/../uploads.php'; uploadManager(['pdf'=>'application/pdf','jpg'=>'image/jpeg','png'=>'image/png'],3145728,['title', 'category'],true,true); ?>
<?php pageFooter(); ?>
