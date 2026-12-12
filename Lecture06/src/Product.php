<?php
namespace App;
class Product implements Displayable {
    public function __construct(private int $id,private string $name,private float $price,private int $stock) {
        if($id<1||trim($name)==='')throw new \InvalidArgumentException('Product ID and name are required.');
        $this->updatePrice($price); $this->updateStock($stock);
    }
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function updatePrice(float $price): void { if(!is_finite($price)||$price<0)throw new \InvalidArgumentException('Price cannot be negative.'); $this->price=$price; }
    public function updateStock(int $stock): void { if($stock<0)throw new \InvalidArgumentException('Stock cannot be negative.'); $this->stock=$stock; }
    public function increaseStock(int $quantity): void { if($quantity<=0)throw new \InvalidArgumentException('Quantity must be positive.'); $this->updateStock($this->stock+$quantity); }
    public function decreaseStock(int $quantity): void { if($quantity<=0)throw new \InvalidArgumentException('Quantity must be positive.'); $this->updateStock($this->stock-$quantity); }
    public function getInventoryValue(): float { return $this->price*$this->stock; }
    public function delivery(): string { return 'Standard delivery'; }
    public function display(): array { return [$this->id,$this->name,number_format($this->price,2),$this->stock,number_format($this->getInventoryValue(),2),$this->delivery()]; }
}
