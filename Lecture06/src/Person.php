<?php
namespace App;
class Person {
    public function __construct(protected string $name) { if(trim($name)==='')throw new \InvalidArgumentException('Name is required.'); }
    public function role(): string { return 'Person'; }
    public function introduce(): string { return 'I am '.$this->name; }
    public function getName(): string { return $this->name; }
}
