<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../functions.php';
const TAX_RATE=0.05;
$products=[['Notebook',80,4],['Pen',15,10],['PHP Book',600,2]]; $rows=[]; $subtotal=0;
foreach($products as [$name,$price,$quantity]) { $line=calculateTotal($price,$quantity); $subtotal+=$line; $rows[]=[$name,$price,$quantity,$line]; }
$discount=calculateDiscount($subtotal,$subtotal>=1000?0.10:0); $net=calculatePayable($subtotal,$discount); $tax=calculateTax($net,TAX_RATE);
pageHeader('Product invoice');
?>
<?php table(['Product','Price AFN','Quantity','Line total'],$rows); table(['Subtotal','Discount','Tax (5%)','Final total'],[[$subtotal,$discount,$tax,$net+$tax]]); ?><p>Orders of at least 1,000 AFN receive 10% discount. Tax applies after discount.</p>
<?php pageFooter(); ?>
