<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
try { $pdo=require __DIR__.'/database.php'; $message='Connected successfully to MySQL.'; } catch(PDOException $e) { error_log($e->getMessage(),3,__DIR__.'/../../storage/errors.log'); $message='Cannot connect. Check the database configuration.'; }
pageHeader('PDO connection');
?>
<p><?= e($message) ?></p>
<?php pageFooter(); ?>
