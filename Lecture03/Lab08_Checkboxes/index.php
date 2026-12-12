<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Checkboxes');
?>
<?php require __DIR__.'/../forms.php'; registrationForm(['skills'=>'skills'],false); ?>
<?php pageFooter(); ?>
