<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Appointment booking');
?>
<?php require __DIR__.'/../dates.php'; bookingForm(false,true); ?>
<?php pageFooter(); ?>
