<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$studentName='Baryalai Khushal'; $age=21; $semester=5; $department='Software Engineering';
$profile='Student: '.$studentName;
pageHeader('Student profile');
?>
<h2><?= e($profile) ?></h2><p>Age: <?= $age ?></p><p>Semester: <?= $semester ?></p><p>Department: <?= e($department) ?></p>
<?php pageFooter(); ?>
