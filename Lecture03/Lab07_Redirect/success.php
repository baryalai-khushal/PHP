<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$registration=$_SESSION['registration']??null; unset($_SESSION['registration']);
pageHeader('Registration complete');
?>
<?php if($registration): ?><p class="success">Thank you, <?= e($registration['full_name']) ?>. Registration received.</p><?php else: ?><p>No recent registration. <a href="register.php">Register</a></p><?php endif; ?>
<?php pageFooter(); ?>
