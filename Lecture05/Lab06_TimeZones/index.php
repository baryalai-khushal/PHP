<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$utc=new DateTimeImmutable('now',new DateTimeZone('UTC')); $rows=[]; foreach(['UTC','Asia/Kabul','Europe/London','America/New_York'] as $zone)$rows[]=[$zone,$utc->setTimezone(new DateTimeZone($zone))->format('Y-m-d H:i:s P')];
pageHeader('Time zone converter');
?>
<?php table(['Time zone','Local date / time and offset'],$rows); ?><p>Named time zones apply historical and daylight-saving rules. Manual offsets do not represent those rules.</p>
<?php pageFooter(); ?>
