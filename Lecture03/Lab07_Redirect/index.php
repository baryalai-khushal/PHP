<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Redirect');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['full_name'=>'text','email'=>'email'],true); ?>
<?php pageFooter(); ?>
