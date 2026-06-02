<?php
require_once __DIR__ . "/../config/db.php";

$rows = $pdo->query("
  SELECT full_name, rating, review_text, image_path, created_at
  FROM reviews
  WHERE status='APPROVED'
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json; charset=utf-8");
echo json_encode(["items" => $rows], JSON_UNESCAPED_UNICODE);
