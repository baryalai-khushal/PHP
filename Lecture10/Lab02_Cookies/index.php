<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$languages=['en'=>'English','fa'=>'Dari','ps'=>'Pashto']; $errors=[];
if(isPost()) { verifyCsrf(); $language=input('language'); if(!isset($languages[$language]))$errors[]='Invalid language.';else { setcookie('homework_language',input('action')==='delete'?'':$language,['expires'=>input('action')==='delete'?time()-3600:time()+86400*30,'path'=>'/','secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']); redirect('read.php'); } }
pageHeader('Language cookie');
?>
<?php errors($errors); ?><form method="post"><?php csrfField(); selectField('language','Language',$languages); ?><button name="action" value="save">Save / change</button><button name="action" value="delete">Delete</button></form><p>Secure sends cookies over HTTPS, HttpOnly blocks JavaScript access, and SameSite limits cross-site sending. On local HTTP, Secure is disabled.</p>
<?php pageFooter(); ?>
