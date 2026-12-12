<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$errors=[]; $students=[]; $enrollments=[];
if(isPost()) { verifyCsrf();
    if(filter_var(input('id'),FILTER_VALIDATE_INT)===false)$errors[]='ID must be a whole number.';
    if(!$errors)try { $student=new App\Student((int)input('id'),input('name'),input('email')); $students[]=$student;
    if(isset($_POST['course_title'])) { if(filter_var(input('credits'),FILTER_VALIDATE_INT)===false)throw new InvalidArgumentException('Credits must be a whole number.'); $course=new App\Course(input('course_code'),input('course_title'),(int)input('credits')); $enrollments[]=new App\Enrollment($student,$course); }
    }catch(InvalidArgumentException $e){$students=[];$errors[]=$e->getMessage();}
}
pageHeader('OOP student registration');
?>
<?php errors($errors); ?><form method="post"><?php csrfField(); field('id','Student ID','number',input('id')); field('name','Name','text',input('name')); field('email','Email','email',input('email')); ?><?php field('course_code','Course code','text',input('course_code')); field('course_title','Course title','text',input('course_title')); field('credits','Credits (1–6)','number',input('credits')); ?><button>Add student</button></form><?php table(['ID','Name','Email','Role'],array_map(fn($s)=>$s->display(),$students)); if($enrollments)table(['Student','Email','Course'],array_map(fn($v)=>$v->display(),$enrollments)); ?>
<?php pageFooter(); ?>
