<?php
namespace App;
class Course implements Displayable {
    public function __construct(private string $code,private string $title,private int $credits) { if(trim($code)===''||trim($title)===''||$credits<1||$credits>6)throw new \InvalidArgumentException('Valid course code, title and credits (1–6) required.'); }
    public function display(): array { return [$this->code,$this->title,$this->credits]; }
    public function getTitle(): string { return $this->title; }
}
