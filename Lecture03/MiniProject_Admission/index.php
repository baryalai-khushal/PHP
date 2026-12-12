<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Student admission');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['name'=>'text','email'=>'email','age'=>'number','gender'=>'gender','semester'=>'semester','department'=>'department','skills'=>'skills'],false); ?>
<?php pageFooter(); ?>
