<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../../shared/Database.php';$pdo=(new Database())->connect();$groups=[];foreach([0,10,20] as $offset){$s=$pdo->prepare('SELECT id,name,email FROM students ORDER BY id LIMIT :limit OFFSET :offset');$s->bindValue(':limit',10,PDO::PARAM_INT);$s->bindValue(':offset',$offset,PDO::PARAM_INT);$s->execute();$groups[$offset]=$s->fetchAll();}
pageHeader('LIMIT and OFFSET');
?>
<p>Import seed.sql for 35 sample students.</p><?php foreach($groups as $offset=>$rows){echo '<h2>LIMIT 10 OFFSET '.e($offset).'</h2>';table(['ID','Name','Email'],array_map('array_values',$rows));} ?>
<?php pageFooter(); ?>
