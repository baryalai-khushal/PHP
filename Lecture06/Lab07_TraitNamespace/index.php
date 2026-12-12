<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
use App\StudentService;
use App\CourseService;
$studentService=new StudentService(); $courseService=new CourseService();
pageHeader('Trait and namespace');
?>
<p><?= e($studentService->run()) ?></p><p><?= e($courseService->run()) ?></p>
<?php pageFooter(); ?>
