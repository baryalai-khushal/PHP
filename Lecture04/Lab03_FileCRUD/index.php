<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$dir=__DIR__.'/data'; if(!is_dir($dir))mkdir($dir,0755,true); if(!is_dir($dir.'/backup'))mkdir($dir.'/backup');
$message=''; $current=is_file($dir.'/renamed.txt')?$dir.'/renamed.txt':$dir.'/notes.txt';
if(isPost()) { verifyCsrf(); $action=input('action'); $ok=false;
 switch($action) { case 'create': case 'update': $ok=file_put_contents($current,input('content'),LOCK_EX)!==false; break;
 case 'rename': $ok=is_file($current)&&$current!==$dir.'/renamed.txt'&&rename($current,$dir.'/renamed.txt'); if($ok)$current=$dir.'/renamed.txt'; break;
 case 'backup': $ok=is_file($current)&&copy($current,$dir.'/backup/notes.txt'); break;
 case 'delete': $ok=input('confirm')==='yes'&&is_file($current)&&unlink($current); break; }
 $message=$ok?'Operation completed.':'Operation failed or confirmation missing.';
}
$content=is_file($current)?file_get_contents($current):'';
pageHeader('Text file manager');
?>
<p><?= e($message) ?></p><form method="post"><?php csrfField(); ?><label>Content<textarea name="content"><?= e($content) ?></textarea></label><label><input type="checkbox" name="confirm" value="yes">Confirm deletion</label><?php foreach(['create','update','rename','backup','delete'] as $action): ?><button name="action" value="<?= $action ?>"><?= ucfirst($action) ?></button><?php endforeach; ?></form><pre><?= e($content) ?></pre>
<?php pageFooter(); ?>
