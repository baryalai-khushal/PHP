<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$rows=[];
foreach ([49,50,59,60,79,80] as $marks) {
    if ($marks>=80) $result='Excellent'; elseif ($marks>=60) $result='Good'; elseif ($marks>=50) $result='Passed'; else $result='Failed';
    $rows[]=[$marks,$result];
}
pageHeader('Grade checker');
?>
<?php table(['Marks','Result'],$rows); ?>
<?php pageFooter(); ?>
