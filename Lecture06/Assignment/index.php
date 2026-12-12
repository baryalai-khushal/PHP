<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
require __DIR__.'/../autoload.php';
$errors=[]; $products=[];
if(isPost()) { verifyCsrf();
    if(filter_var(input('id'),FILTER_VALIDATE_INT)===false||filter_var(input('stock'),FILTER_VALIDATE_INT)===false||!is_numeric(input('price')))$errors[]='Enter a numeric price and whole-number ID and stock.';
    $types=['digital'=>App\DigitalProduct::class,'physical'=>App\PhysicalProduct::class];
    if(!isset($types[input('type')]))$errors[]='Choose a valid product type.';
    if(!$errors)try { $class=$types[input('type')]; $products[]=new $class((int)input('id'),input('name'),(float)input('price'),(int)input('stock')); }catch(InvalidArgumentException $e){$errors[]=$e->getMessage();}
}
pageHeader('Product management');
?>
<?php errors($errors); ?><form method="post"><?php csrfField(); field('id','ID','number',input('id')); field('name','Product name','text',input('name')); field('price','Price AFN','number',input('price')); field('stock','Stock','number',input('stock')); selectField('type','Product type',['physical'=>'Physical product','digital'=>'Digital product'],input('type')); ?><button>Add product</button></form><?php table(['ID','Name','Price','Stock','Inventory value','Delivery'],array_map(fn($p)=>$p->display(),$products)); ?>
<?php pageFooter(); ?>
