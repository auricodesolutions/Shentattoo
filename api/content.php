<?php
require __DIR__.'/../admin/bootstrap.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$out=[]; foreach(['portfolio','collection','testimonials'] as $kind) $out[$kind]=array_values(array_filter(rows($kind),fn($r)=>!empty($r['published'])));
$s=db()->query("SELECT value FROM settings WHERE `key`='about'"); $out['about']=$s->fetchColumn() ?: '/assets/about/owner.jpg.webp'; echo json_encode($out);

