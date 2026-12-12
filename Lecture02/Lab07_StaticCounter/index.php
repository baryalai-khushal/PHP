<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
function normalCounter(): int { $count=0; return ++$count; }
function staticCounter(): int { static $count=0; return ++$count; }
$rows=[]; for($i=1;$i<=3;$i++) $rows[]=[$i,normalCounter(),staticCounter()];
pageHeader('Static counter');
?>
<?php table(['Call','Local counter','Static counter'],$rows); ?><p>The local value resets on each call; static retains its value during this request.</p>
<?php pageFooter(); ?>
