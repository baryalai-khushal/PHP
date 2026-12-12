<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$ascending=[]; $n=1; while ($n<=20) { $ascending[]=$n; $n++; }
$descending=[]; for ($n=20;$n>=1;$n--) $descending[]=$n;
$even=[]; $odd=[]; for ($n=1;$n<=20;$n++) { if ($n%2===0) $even[]=$n; else $odd[]=$n; }
$sum=0; for ($n=1;$n<=100;$n++) $sum+=$n;
pageHeader('Loop practice');
?>
<?php table(['Exercise','Output'],[['While 1–20',implode(', ',$ascending)],['For 20–1',implode(', ',$descending)],['Even',implode(', ',$even)],['Odd',implode(', ',$odd)],['Sum 1–100',$sum]]); ?>
<?php pageFooter(); ?>
