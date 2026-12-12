<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Student course registration');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['student_name'=>'text','student_id'=>'text','email'=>'email','semester'=>'semester','course'=>'course','gender'=>'gender','skills'=>'skills','credits'=>'number'],true); ?>
<?php pageFooter(); ?>
