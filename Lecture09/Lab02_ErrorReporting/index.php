<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$mode=input('mode',$_GET)==='development'?'development':'production'; error_reporting(E_ALL); ini_set('display_errors',$mode==='development'?'1':'0'); ini_set('log_errors','1'); ini_set('error_log',__DIR__.'/../../storage/errors.log');
if(isPost()) { verifyCsrf(); trigger_error('Controlled classroom warning',E_USER_WARNING); }
pageHeader('Error reporting');
?>
<p>Mode: <?= e($mode) ?>. Development displays warnings; production logs them.</p><a href="?mode=development">Development</a> / <a href="?mode=production">Production</a><form method="post"><?php csrfField(); ?><button>Trigger controlled warning</button></form>
<?php pageFooter(); ?>
