<?php
namespace App;
class CourseService { use Logger; public function run(): string { $this->log('CourseService called'); return 'CourseService logged an activity.'; } }
