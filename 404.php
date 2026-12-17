<?php
http_response_code(404);header('Content-Type: text/html; charset=utf-8');header('X-Robots-Tag: noindex, follow');
$html=file_get_contents(__DIR__.'/index.html');$html=preg_replace('~<title>.*?</title>~s','<title>Page not found | Shen Tattoo Studio</title>',$html);$html=preg_replace('~<meta name="robots"[^>]*>~','<meta name="robots" content="noindex,follow">',$html);echo $html;
