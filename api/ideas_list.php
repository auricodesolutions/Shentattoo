<?php
require_once __DIR__ . "/../config/db.php";

$limit = 20;
$stmt = $pdo->prepare("SELECT id,title,category,image_path FROM tattoo_ideas WHERE is_active=1 ORDER BY id DESC LIMIT ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->execute();

header("Content-Type: application/json; charset=utf-8");
echo json_encode(["items" => $stmt->fetchAll()]);
