<?php
require __DIR__.'/../admin/bootstrap.php';
$slug=(string)($_GET['slug']??'');$product=null;
foreach(rows('collection') as $item)if(!empty($item['published']) && ($item['slug']??'')===$slug){$product=$item;break;}
$html=file_get_contents(__DIR__.'/../index.html');
$title=$product ? $product['name'].' | Shen Tattoo Studio' : 'Item not found | Shen Tattoo Studio';
$description=$product ? (($product['description'] ?? '') ?: 'Explore '.$product['name'].' at Shen Tattoo Studio in Panadura. Ask the studio about availability, sizing and fit.') : 'This item is not in our current collection.';
$url='https://shentattoo.com/shop/'.rawurlencode($slug).'/';$image='https://shentattoo.com'.($product['image']??'/assets/logo.jpg.webp');
if(!$product)http_response_code(404);
$html=preg_replace('~<title>.*?</title>~s','<title>'.h($title).'</title>',$html);
foreach(['description'=>$description,'robots'=>$product?'index,follow,max-image-preview:large':'noindex,follow','twitter:title'=>$title,'twitter:description'=>$description,'twitter:image'=>$image] as $key=>$value)$html=preg_replace('~<meta name="'.preg_quote($key,'~').'"[^>]*>~','<meta name="'.$key.'" content="'.h($value).'">',$html);
foreach(['og:title'=>$title,'og:description'=>$description,'og:url'=>$url,'og:image'=>$image] as $key=>$value)$html=preg_replace('~<meta property="'.preg_quote($key,'~').'"[^>]*>~','<meta property="'.$key.'" content="'.h($value).'">',$html);
$html=preg_replace('~<link rel="canonical"[^>]*>~','<link rel="canonical" href="'.h($url).'">',$html);
header('Content-Type: text/html; charset=utf-8');header('Cache-Control: no-store');echo $html;

