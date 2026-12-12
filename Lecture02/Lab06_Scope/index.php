<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$siteName='Web Development II';
function directAccess(): string { return $siteName ?? 'Undefined in local scope'; }
function globalAccess(): string { global $siteName; return $siteName; }
function parameterAccess(string $name): string { return $name; }
pageHeader('Variable scope');
?>
<?php table(['Method','Result'],[['Direct',directAccess()],['global',globalAccess()],['Parameter',parameterAccess($siteName)]]); ?><p>A parameter makes the dependency explicit and is easier to test.</p>
<?php pageFooter(); ?>
