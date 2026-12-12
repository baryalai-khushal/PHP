<?php
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
if(preg_match('~(?:^|/)(?:\.[^/]*|storage|config|database|tools|tests|src|shared)(?:/|$)~',$path) && !in_array($path,['/shared/style.css','/shared/app.js'],true)) { http_response_code(404);exit('Not found'); }
$target=realpath(__DIR__.$path);
if(!$target || !str_starts_with($target,__DIR__.DIRECTORY_SEPARATOR)) { if($path!=='/') { http_response_code(404);exit('Not found'); } }
return false;
