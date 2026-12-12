<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$q=substr(input('q',$_GET),0,100);
pageHeader('Basic search form');
?>
<form method="get"><?php field('q','Search students','search',$q,false); ?><button>Search</button></form><p><?= $q===''?'Enter a search term.':'You searched for '.e($q) ?></p>
<?php pageFooter(); ?>
