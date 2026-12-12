<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
function notify(App\Notifier $notifier,string $message): string { return $notifier->send($message); }
pageHeader('Notifier interface');
?>
<p><?= e(notify(new App\EmailNotifier(),'Your course is ready.')) ?></p><p><?= e(notify(new App\SmsNotifier(),'Your course is ready.')) ?></p><p>Both implementations satisfy the same interface, so notify() can accept either object.</p>
<?php pageFooter(); ?>
