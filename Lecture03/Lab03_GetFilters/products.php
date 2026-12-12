<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$category=input('category',$_GET); $sort=input('sort',$_GET); $errors=[];
if(!in_array($category,['','books','stationery'],true))$errors[]='Invalid category.';
if(!in_array($sort,['','price','name'],true))$errors[]='Invalid sort option.';
pageHeader('Product filters');
?>
<?php errors($errors); ?><form method="get"><?php selectField('category','Category',[''=>'All','books'=>'Books','stationery'=>'Stationery'],$category); selectField('sort','Sort',['name'=>'Name','price'=>'Price'],$sort); ?><button>Filter</button></form><p>Category: <?= e($category) ?> | Sort: <?= e($sort) ?></p>
<?php pageFooter(); ?>
