<?php
namespace App;
class BankAccount {
    private float $balance=0;
    public function deposit(float $amount): void { if(!is_finite($amount)||$amount<=0)throw new \InvalidArgumentException('Deposit must be positive.'); $this->balance+=$amount; }
    public function withdraw(float $amount): void { if(!is_finite($amount)||$amount<=0||$amount>$this->balance)throw new \InvalidArgumentException('Invalid withdrawal.'); $this->balance-=$amount; }
    public function getBalance(): float { return $this->balance; }
}
