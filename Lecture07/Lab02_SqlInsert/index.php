<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../../shared/Database.php';
$pdo=(new Database())->connect();
$rows=$pdo->query('SELECT id,name,email,department FROM students ORDER BY id LIMIT 5')->fetchAll();
pageHeader('SqlInsert');
?>
<?php if($rows)table(array_keys($rows[0]),array_map('array_values',$rows)); else echo '<p>Import schema.sql and seed.sql to prepare the records.</p>'; ?>
<?php pageFooter(); ?>
