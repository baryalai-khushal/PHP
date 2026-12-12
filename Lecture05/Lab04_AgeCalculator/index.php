<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$errors=[]; $age=null;
if(isPost()) { verifyCsrf(); require __DIR__.'/../dates.php'; $birth=parseAppointment(input('birth_date'),'00:00'); $today=new DateTimeImmutable('today'); if(!$birth||$birth>$today)$errors[]='Enter a valid birth date in the past.'; else $age=$birth->diff($today); }
pageHeader('Age calculator');
?>
<?php errors($errors); ?><form method="post"><?php csrfField(); field('birth_date','Date of birth','date',input('birth_date')); ?><button>Calculate age</button></form><?php if($age): ?><p><?= $age->y ?> years, <?= $age->m ?> months, <?= $age->d ?> days</p><?php endif; ?>
<?php pageFooter(); ?>
