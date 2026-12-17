<?php
require __DIR__.'/../admin/bootstrap.php';header('Content-Type: application/xml; charset=utf-8');header('Cache-Control: no-store');
$paths=['/','/work/','/shop/','/reviews/','/booking/'];foreach(rows('collection') as $item)if(!empty($item['published']) && !empty($item['slug']))$paths[]='/shop/'.rawurlencode($item['slug']).'/';
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';foreach(array_unique($paths) as $path)echo '<url><loc>'.htmlspecialchars('https://shentattoo.com'.$path,ENT_XML1,'UTF-8').'</loc></url>';echo '</urlset>';
