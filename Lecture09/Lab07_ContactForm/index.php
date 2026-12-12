<?php
require_once __DIR__ . '/../../shared/bootstrap.php';

pageHeader('Contact form');
?>
<?php require __DIR__.'/../../shared/contact.php'; contactForm(); ?>
<?php pageFooter(); ?>
