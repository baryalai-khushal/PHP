<?php
spl_autoload_register(function(string $class): void { if(str_starts_with($class, 'App\\')) { $file=__DIR__.'/src/'.substr($class,4).'.php'; if(is_file($file))require $file; } });
