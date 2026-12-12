<?php

class Human {
    protected $name;
    protected $age;
    protected $gender;

    public function __construct($name, $age, $gender) {
        $this->name = $name;
        $this->age = $age;
        $this->gender = $gender;
    }
}


class Student extends Human {
    private $studentId;

    public function __construct($name, $age, $gender, $studentId) {
        parent::__construct($name, $age, $gender);
        $this->studentId = $studentId;
    }

    public function showDetails(): void {
    echo "Student Name: " . $this->name . "<br>"
        . "Age: " . $this->age . "<br>"
        . "Gender: " . $this->gender . "<br>"
        . "Student ID: " . $this->studentId;
}
}

$student1 = new Student("Alice", 20, "Female", "S12345");

$student1->showDetails();
