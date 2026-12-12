<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$people=[new App\Student(1,'Baryalai','baryalai@example.com'),new App\Teacher('Roheed')];
pageHeader('Inheritance');
?>
<?php foreach($people as $person)echo '<p>'.e($person->role().': '.$person->introduce()).'</p>'; ?>
<?php pageFooter(); ?>
