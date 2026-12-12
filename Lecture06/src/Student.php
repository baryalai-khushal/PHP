<?php
namespace App;
class Student extends Person implements Displayable {
    public function __construct(private int $id,string $name,private string $email) { parent::__construct($name); if($id<1||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new \InvalidArgumentException('Valid ID and email required.'); }
    public function role(): string { return 'Student'; }
    public function introduce(): string { return parent::introduce().', a student.'; }
    public function getEmail(): string { return $this->email; }
    public function display(): array { return [$this->id,$this->name,$this->email,$this->role()]; }
}
