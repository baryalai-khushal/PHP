<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$threshold=30000; $bonusRate=0.10; $rows=[];
foreach ([20000,30000,45000] as $salary) { $bonus=$salary >= $threshold ? $salary*$bonusRate : 0; $rows[]=[$salary,$bonus,$salary+$bonus]; }
pageHeader('Salary decision');
?>
<p>A 10% bonus applies when salary is at least 30,000 AFN.</p><?php table(['Original salary','Bonus','Final salary'],$rows); ?>
<?php pageFooter(); ?>
