<?php
namespace App;
class CashPayment extends Payment {
 public function pay(float $amount): string { $this->validate($amount); return 'Cash payment recorded: '.number_format($amount,2).' AFN'; }
}
