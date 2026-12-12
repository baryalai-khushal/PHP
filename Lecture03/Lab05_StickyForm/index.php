<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('StickyForm');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['full_name'=>'text','email'=>'email','semester'=>'semester','password'=>'password'],false); ?>
<?php pageFooter(); ?>
