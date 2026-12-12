<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$payments=[new App\CashPayment(),new App\CardPayment()];
pageHeader('Abstract payments');
?>
<?php foreach($payments as $payment)echo '<p>'.e($payment->pay(500)).'</p>'; ?><p>These are payment demonstrations; no external transaction is made.</p>
<?php pageFooter(); ?>
