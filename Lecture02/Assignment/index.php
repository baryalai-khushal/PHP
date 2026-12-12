<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../functions.php';
$students=['Baryalai'=>86,'Ahmad'=>49,'Maryam'=>95,'Fatima'=>70,'Ali'=>40];
$marks=array_values($students); $passed=0;
foreach($students as $name=>$mark) if(isPassed($mark))$passed++;

pageHeader('Student marks report');
?>
<table><tr><th>Name</th><th>Marks</th><th>Grade</th><th>Result</th><th>Note</th></tr><?php foreach($students as $name=>$mark): ?><tr class="<?= ($mark===max($marks)||$mark===min($marks))?'highlight':'' ?>"><td><?= e($name) ?></td><td><?= $mark ?></td><td><?= getGrade($mark) ?></td><td><?= isPassed($mark)?'Passed':'Failed' ?></td><td><?= $mark===max($marks)?'Highest':($mark===min($marks)?'Lowest':'') ?></td></tr><?php endforeach; ?></table><p>Average: <?= number_format(classAverage($marks),2) ?> | Passed: <?= $passed ?> | Failed: <?= count($students)-$passed ?></p>
<?php pageFooter(); ?>
