<?php
namespace App;
class StudentService { use Logger; public function run(): string { $this->log('StudentService called'); return 'StudentService logged an activity.'; } }
