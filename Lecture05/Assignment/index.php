<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Event registration');
?>
<?php require __DIR__.'/../dates.php'; bookingForm(true,false); ?>
<?php pageFooter(); ?>
