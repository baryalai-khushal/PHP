<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$formats=['Y-m-d','d/m/Y','F j, Y','l, F j, Y','D, M j, y','H:i:s','h:i A']; $rows=[]; foreach($formats as $f)$rows[]=[$f,date($f)];
pageHeader('Date formatter');
?>
<p>Time zone: Asia/Kabul</p><?php table(['Format','Output'],$rows); ?><p>Y: four-digit year; y: two-digit year; m: padded month; d: padded day; j: day; F: full month; M: short month; l: full weekday; D: short weekday; H: 24-hour; h: 12-hour; i: minutes; s: seconds; A: AM/PM. Punctuation is literal.</p>
<?php pageFooter(); ?>
