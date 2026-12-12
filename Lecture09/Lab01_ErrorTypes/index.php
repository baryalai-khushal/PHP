<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$examples=[['Syntax','Missing semicolon: echo "Hello"','Corrected: echo "Hello";'],['Runtime','Reading a missing file','Corrected: check is_file() before reading'],['Logical','Adding a discount to the total','Corrected: subtract the discount']]; $total=1000; $discount=100;
pageHeader('PHP error types');
?>
<?php table(['Type','Problem','Correction'],$examples); ?><p>Correct payable: <?= $total-$discount ?></p><p>Run the syntax-error text separately in a scratch file to observe a parser error without breaking this page.</p>
<?php pageFooter(); ?>
