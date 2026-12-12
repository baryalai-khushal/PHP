<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$product=new App\Product(1,'Notebook',80,10); $product->increaseStock(5); $product->decreaseStock(3); $message=''; try{$product->decreaseStock(100);}catch(InvalidArgumentException $e){$message=$e->getMessage();}
pageHeader('Product inventory');
?>
<?php table(['ID','Name','Price','Stock','Value','Delivery'],[$product->display()]); ?><p><?= e($message) ?></p>
<?php pageFooter(); ?>
