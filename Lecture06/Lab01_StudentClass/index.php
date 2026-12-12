<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$students=[new App\Student(1,'Baryalai','baryalai@example.com'),new App\Student(2,'Maryam','maryam@example.com'),new App\Student(3,'Ahmad','ahmad@example.com')];
pageHeader('Student class');
?>
<?php table(['ID','Name','Email','Role'],array_map(fn($s)=>$s->display(),$students)); foreach($students as $s)echo '<p>'.e($s->introduce().' '.$s->getEmail()).'</p>'; ?>
<?php pageFooter(); ?>
