<?php
require __DIR__.'/../admin/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
echo json_encode(['testimonials'=>array_values(array_filter(rows('testimonials'),fn($r)=>!empty($r['published'])))]);
