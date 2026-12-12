<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$record=$_SESSION['registration']??null; unset($_SESSION['registration']);
pageHeader('Course registration complete');
?>
<?php if($record): ?><p class="success">Course registration received.</p><?php table(['Field','Value'],array_map(fn($k,$v)=>[$k,is_array($v)?implode(', ',$v):$v],array_keys($record),array_values($record))); else: ?><p>No registration to display.</p><?php endif; ?>
<?php pageFooter(); ?>
