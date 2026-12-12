<?php
if(PHP_SAPI!=='cli') { http_response_code(404); exit; }
require __DIR__.'/../shared/Database.php';
if($argc<4)exit("Usage: php tools/create-user.php name email admin|user\nPassword is read from the HOMEWORK_USER_PASSWORD environment variable.\n");
[$script,$name,$email,$role]=$argv; $password=getenv('HOMEWORK_USER_PASSWORD');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($role,['admin','user'],true)||strlen($password?:'')<8)exit("Invalid email, role or password (minimum 8 characters).\n");
$pdo=(new Database())->connect();$stmt=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(:name,:email,:password,:role)');$stmt->execute(['name'=>$name,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT),'role'=>$role]);echo "User created.\n";
