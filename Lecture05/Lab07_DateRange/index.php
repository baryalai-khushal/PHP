<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$start=new DateTimeImmutable('first day of this month'); $end=$start->add(new DateInterval('P14D')); $period=new DatePeriod($start,new DateInterval('P1D'),$end);
pageHeader('Date range');
?>
<p>Fourteen days, starting on the first of this month. Saturday and Sunday are highlighted.</p><table><tr><th>Date</th><th>Weekday</th></tr><?php foreach($period as $date): ?><tr class="<?= $date->format('N')>=6?'weekend':'' ?>"><td><?= e($date->format('Y-m-d')) ?></td><td><?= e($date->format('l')) ?></td></tr><?php endforeach; ?></table>
<?php pageFooter(); ?>
