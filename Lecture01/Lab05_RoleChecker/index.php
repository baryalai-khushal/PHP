<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$rows=[];
foreach (['admin','teacher','student','guest','unknown'] as $role) {
 switch ($role) { case 'admin': $message='Manage all accounts'; break; case 'teacher': $message='Manage courses and results'; break; case 'student': $message='View your courses'; break; case 'guest': $message='Welcome, guest'; break; default: $message='Unknown role'; }
 $rows[]=[$role,$message];
}
pageHeader('Role checker');
?>
<?php table(['Role','Dashboard message'],$rows); ?>
<?php pageFooter(); ?>
