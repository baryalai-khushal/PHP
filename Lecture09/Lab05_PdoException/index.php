<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../../shared/Database.php'; $message='';
if(isPost()) { verifyCsrf(); try { $pdo=(new Database())->connect(); $pdo->query('SELECT * FROM deliberately_missing_lab_table'); }catch(PDOException $e){error_log(date(DATE_ATOM).' '.$e->getMessage()."\n",3,__DIR__.'/../../storage/errors.log');$message='The requested data is unavailable. Please try again later.';} }
pageHeader('PDO exception handling');
?>
<form method="post"><?php csrfField(); ?><button>Test missing-table failure</button></form><p><?= e($message) ?></p><p>The connection configuration remains unchanged; the failed query is isolated to this exercise.</p>
<?php pageFooter(); ?>
