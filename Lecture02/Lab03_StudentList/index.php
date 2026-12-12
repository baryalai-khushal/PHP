<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$students=['Baryalai','Ahmad','Maryam','Fatima','Ali'];
pageHeader('Student list');
?>
<ul><?php foreach($students as $i=>$student): ?><li><?= $i+1 ?>. <?= e($student) ?></li><?php endforeach; ?></ul><p>Total students: <?= count($students) ?></p>
<?php pageFooter(); ?>
