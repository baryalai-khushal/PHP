<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$q=input('q',$_GET);
pageHeader('GET search');
?>
<form method="get"><?php field('q','Search','search',$q,false); ?><button>Search</button></form><p>You searched for <?= e($q) ?></p>
<?php pageFooter(); ?>
