<?php
$config=['host'=>getenv('DB_HOST')?:'127.0.0.1','port'=>getenv('DB_PORT')?:'3306','name'=>getenv('DB_NAME')?:'webdev2','user'=>getenv('DB_USER')?:'root','password'=>getenv('DB_PASSWORD')?:''];
if(is_file(__DIR__.'/local.php'))$config=array_replace($config,require __DIR__.'/local.php');
return $config;
