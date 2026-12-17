<?php
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH));
if(preg_match('~^/(storage)(/|$)~',$path)){http_response_code(403);exit;}
if($path==='/sitemap.xml'){require __DIR__.'/api/sitemap.php';return true;}
if(preg_match('~^/shop/([^/]+)/?$~',$path,$match)){$_GET['slug']=$match[1];require __DIR__.'/api/product_page.php';return true;}
$file=realpath(__DIR__.$path);if($file && str_starts_with($file,__DIR__.DIRECTORY_SEPARATOR) && (is_file($file)||is_dir($file)))return false;
if(in_array($path,['/','/work/','/shop/','/reviews/','/booking/'])){readfile(__DIR__.'/index.html');return true;}
require __DIR__.'/404.php';return true;
