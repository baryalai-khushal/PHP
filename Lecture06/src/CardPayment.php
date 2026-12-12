<?php
namespace App;
class CardPayment extends Payment {
 public function pay(float $amount): string { $this->validate($amount); return 'Card payment recorded: '.number_format($amount,2).' AFN'; }
}
