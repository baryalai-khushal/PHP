<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$account=new App\BankAccount(); $rows=[];
foreach([['deposit',1000],['withdraw',250],['deposit',-10],['withdraw',2000]] as [$method,$amount]) { try { $account->$method($amount); $message='Accepted'; }catch(InvalidArgumentException $e){$message=$e->getMessage();} $rows[]=[$method,$amount,$message,$account->getBalance()]; }
pageHeader('Bank account');
?>
<?php table(['Operation','Amount','Result','Balance'],$rows); ?>
<?php pageFooter(); ?>
