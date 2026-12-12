<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$now=new DateTimeImmutable(); $event=$now->add(new DateInterval('P30D')); $difference=$now->diff($event);
pageHeader('Event countdown');
?>
<p>Event: <?= e($event->format('l, F j, Y H:i')) ?></p><p><?= $event>$now?$difference->days.' days remaining':'Event passed' ?></p>
<?php pageFooter(); ?>
