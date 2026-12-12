<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$deadline=new DateTimeImmutable('tomorrow 23:59:59'); $rows=[];
foreach([$deadline->sub(new DateInterval('PT1H')),$deadline,$deadline->add(new DateInterval('PT1H'))] as $test)$rows[]=[$test->format('Y-m-d H:i:s'),$test<=$deadline?'Open':'Closed',$test->diff($deadline)->format('%a days %h hours')];
pageHeader('Assignment deadline');
?>
<p>Deadline: <?= e($deadline->format('Y-m-d H:i:s T')) ?></p><?php table(['Test time','Status','Distance from deadline'],$rows); ?>
<?php pageFooter(); ?>
