<?php
declare(strict_types=1);

require_once __DIR__ . "/../config/db.php";

header("Content-Type: text/plain; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit;
}

$name   = trim($_POST["name"] ?? "");
$rating = (int)($_POST["rating"] ?? 0);
$text   = trim($_POST["text"] ?? "");

if ($name === "" || $text === "" || $rating < 1 || $rating > 5) {
  http_response_code(400);
  echo "Invalid";
  exit;
}

$imgPath = null;

/* ✅ Image upload (optional) */
if (isset($_FILES["image"]) && is_array($_FILES["image"])) {
  $f = $_FILES["image"];

  $err = (int)($f["error"] ?? UPLOAD_ERR_NO_FILE);

  // if no file selected -> skip
  if ($err !== UPLOAD_ERR_NO_FILE) {

    if ($err !== UPLOAD_ERR_OK) {
      http_response_code(400);
      echo "Invalid";
      exit;
    }

    // size limit (4MB)
    $size = (int)($f["size"] ?? 0);
    if ($size > 4 * 1024 * 1024) {
      http_response_code(400);
      echo "Invalid";
      exit;
    }

    $ext = strtolower(pathinfo($f["name"] ?? "", PATHINFO_EXTENSION));
    $allowed = ["jpg","jpeg","png","webp"];
    if (!in_array($ext, $allowed, true)) {
      http_response_code(400);
      echo "Invalid";
      exit;
    }

    // real image check
    if (empty($f["tmp_name"]) || @getimagesize($f["tmp_name"]) === false) {
      http_response_code(400);
      echo "Invalid";
      exit;
    }

    $dir = __DIR__ . "/../uploads/reviews";
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
      http_response_code(500);
      echo "ERR";
      exit;
    }

    $safeName = date("Ymd_His") . "_" . bin2hex(random_bytes(8)) . "." . $ext;
    $dest = $dir . "/" . $safeName;

    if (!@move_uploaded_file($f["tmp_name"], $dest)) {
      http_response_code(500);
      echo "ERR";
      exit;
    }

    $imgPath = "/uploads/reviews/" . $safeName;
  }
}

try {
  // ✅ prevent accidental double insert (same content within last 2 minutes)
  $check = $pdo->prepare("
    SELECT id
    FROM reviews
    WHERE full_name = ?
      AND rating = ?
      AND review_text = ?
      AND created_at >= (NOW() - INTERVAL 2 MINUTE)
    LIMIT 1
  ");
  $check->execute([$name, $rating, $text]);

  if ($check->fetchColumn()) {
    // delete uploaded image if duplicate
    if ($imgPath) {
      @unlink(__DIR__ . "/.." . $imgPath);
    }
    echo "OK";
    exit;
  }

  // ✅ If you want admin approval, change this to 'PENDING' (only if your DB supports it)
  $status = "APPROVED";

  $stmt = $pdo->prepare("
    INSERT INTO reviews(full_name, rating, review_text, image_path, status)
    VALUES(?,?,?,?,?)
  ");
  $stmt->execute([$name, $rating, $text, $imgPath, $status]);

  echo "OK";
  exit;

} catch (Throwable $e) {
  if ($imgPath) {
    @unlink(__DIR__ . "/.." . $imgPath);
  }
  http_response_code(500);
  echo "ERR";
  exit;
}
