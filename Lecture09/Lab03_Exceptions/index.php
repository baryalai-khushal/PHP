<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
function requirePositive(float $value): float { if($value<0)throw new InvalidArgumentException('Negative value.'); return $value; }
$rows=[]; foreach([50,-1,0] as $v) { try { $result=requirePositive($v); $status='Accepted: '.$result; }catch(InvalidArgumentException $e){$status='Please enter a non-negative value.';} finally { $complete='Validation finished'; } $rows[]=[$v,$status,$complete]; }
pageHeader('Exceptions');
?>
<?php table(['Input','Result','Finally'],$rows); ?>
<?php pageFooter(); ?>
