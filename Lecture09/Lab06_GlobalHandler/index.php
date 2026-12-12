<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
set_exception_handler(function(Throwable $e):void { error_log(date(DATE_ATOM).' '.$e->getMessage()."\n",3,__DIR__.'/../../storage/errors.log');http_response_code(500);echo '<p>Something went wrong. Please try again later.</p>';pageFooter(); });
if(isPost()) { verifyCsrf(); throw new RuntimeException('Deliberate uncaught laboratory exception.'); }
pageHeader('Global exception handler');
?>
<form method="post"><?php csrfField(); ?><button>Test uncaught exception</button></form>
<?php pageFooter(); ?>
