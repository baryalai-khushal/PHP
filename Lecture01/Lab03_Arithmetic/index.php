<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$a=20; $b=6;
$rows=[['Sum',$a+$b],['Difference',$a-$b],['Product',$a*$b],['Division',$b!==0?$a/$b:'Undefined'],['Remainder',$b!==0?$a%$b:'Undefined']];
pageHeader('Arithmetic');
?>
<p>First number: <?= $a ?>, second number: <?= $b ?></p><?php table(['Operation','Result'],$rows); ?>
<?php pageFooter(); ?>
