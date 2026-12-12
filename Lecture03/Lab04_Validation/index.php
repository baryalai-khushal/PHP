<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Validation');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['full_name'=>'text','email'=>'email','age'=>'number'],false); ?>
<?php pageFooter(); ?>
