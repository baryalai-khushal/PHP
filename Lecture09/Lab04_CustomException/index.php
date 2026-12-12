<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../../shared/RecordRepository.php';
try { $emails=['student@example.com']; $email='student@example.com'; if(in_array($email,$emails,true))throw new DuplicateEmailException('Email already exists.'); $message='Registered.'; }
catch(DuplicateEmailException $e){$message='This email is already registered.';}
catch(Exception $e){$message='Registration could not be completed.';}
pageHeader('Custom exception');
?>
<p><?= e($message) ?></p><p>The specific catch handles duplicate email separately from other failures.</p>
<?php pageFooter(); ?>
