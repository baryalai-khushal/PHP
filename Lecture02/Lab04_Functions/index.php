<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../functions.php';
$total=calculateTotal(250,4); $discount=calculateDiscount($total); $payable=calculatePayable($total,$discount);
pageHeader('Invoice functions');
?>
<?php table(['Total','Discount','Payable'],[[$total,$discount,$payable]]); ?>
<?php pageFooter(); ?>
