<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$totalRecords=103;$perPage=10;$totalPages=(int)ceil($totalRecords/$perPage);$rows=[];foreach([1,2,5,11] as $page){$offset=($page-1)*$perPage;$rows[]=[$page,$offset,min($perPage,max(0,$totalRecords-$offset))];}
pageHeader('Pagination mathematics');
?>
<p>Total pages: <?= $totalPages ?>. offset = (page − 1) × perPage. totalPages = ceil(totalRecords / perPage).</p><?php table(['Page','Offset','Rows'],$rows); ?>
<?php pageFooter(); ?>
