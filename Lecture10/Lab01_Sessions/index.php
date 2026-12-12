<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
if(isPost()) { verifyCsrf(); switch(input('action')) { case 'store': $_SESSION['student_name']=input('name'); $_SESSION['department']=input('department'); break; case 'update': $_SESSION['department']=input('department'); break; case 'remove': unset($_SESSION['department']); break; } redirect('read.php'); }
pageHeader('Basic session');
?>
<form method="post"><?php csrfField(); field('name','Name'); field('department','Department'); ?><button name="action" value="store">Store</button><button name="action" value="update">Update department</button><button name="action" value="remove">Remove department</button></form><a href="read.php">Read values on another page</a>
<?php pageFooter(); ?>
