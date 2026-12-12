<?php
function calculateTotal(float $price,int $quantity): float { return $price*$quantity; }
function calculateDiscount(float $total,float $rate=0.10): float { return $total*$rate; }
function calculatePayable(float $total,float $discount): float { return $total-$discount; }
function calculateTax(float $amount,float $rate): float { return $amount*$rate; }
function getGrade(float $marks): string { if($marks>=80)return 'A'; if($marks>=70)return 'B'; if($marks>=60)return 'C'; if($marks>=50)return 'D'; return 'F'; }
function isPassed(float $marks,float $passMark=50): bool { return $marks>=$passMark; }
function classAverage(array $marks): float { return count($marks)?array_sum($marks)/count($marks):0; }
