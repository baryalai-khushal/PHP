<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
$directory=__DIR__.'/data'; if(!is_dir($directory))mkdir($directory,0755,true);
$file=$directory.'/notes.txt'; if(!file_exists($file))file_put_contents($file,"PHP file handling\nRead and write text\nClose resources after use\n",LOCK_EX);
$content=file_exists($file)?file_get_contents($file):'File does not exist.';
pageHeader('Create and read a file');
?>
<pre><?= e($content) ?></pre>
<?php pageFooter(); ?>
