<?php
namespace App;
class Enrollment implements Displayable {
    public function __construct(private Student $student,private Course $course) {}
    public function display(): array { return [$this->student->getName(),$this->student->getEmail(),$this->course->getTitle()]; }
}
