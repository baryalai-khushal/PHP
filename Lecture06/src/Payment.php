<?php
namespace App;
abstract class Payment {
    abstract public function pay(float $amount): string;
    protected function validate(float $amount): void { if(!is_finite($amount)||$amount<=0)throw new \InvalidArgumentException('Amount must be positive.'); }
}
