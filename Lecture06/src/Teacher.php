<?php
namespace App;
class Teacher extends Person {
    public function role(): string { return 'Teacher'; }
    public function introduce(): string { return parent::introduce().', a teacher.'; }
}
