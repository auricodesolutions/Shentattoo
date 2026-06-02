<?php
require_once __DIR__ . "/../config/db.php";

$stmt = $pdo->query("SELECT id,title,image_path FROM gallery_images WHERE is_active=1 ORDER BY id DESC");
header("Content-Type: application/json; charset=utf-8");
echo json_encode(["items" => $stmt->fetchAll()]);
