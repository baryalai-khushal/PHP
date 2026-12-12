<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$file=__DIR__.'/data/activity.log'; $errors=[];
if(isPost()) { verifyCsrf(); $name=input('name'); $activity=input('activity'); if($name===''||$activity==='')$errors[]='Name and activity are required.'; elseif(strlen($name)>100||strlen($activity)>500)$errors[]='Input is too long.'; else { appendRecord($file,['time'=>date(DATE_ATOM),'name'=>$name,'activity'=>$activity]); redirect('index.php'); } }
$rows=[]; if(is_file($file)) { $handle=fopen($file,'r'); while(($line=fgets($handle))!==false) { $record=json_decode($line,true); if($record)$rows[]=array_values($record); } fclose($handle); }
pageHeader('Timestamped activity log');
?>
<?php errors($errors); ?><form method="post"><?php csrfField(); field('name','Student name'); field('activity','Activity'); ?><button>Add activity</button></form><?php table(['Time','Name','Activity'],$rows); ?><ul><?php foreach($rows as $row): ?><li><?= e(implode(' — ',$row)) ?></li><?php endforeach; ?></ul>
<?php pageFooter(); ?>
