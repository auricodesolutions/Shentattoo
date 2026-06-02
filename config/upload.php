<?php
// config/upload.php
declare(strict_types=1);

function upload_image(string $field, string $subdir): string {
  if (!isset($_FILES[$field]) || $_FILES[$field]["error"] !== UPLOAD_ERR_OK) {
    throw new Exception("Image upload failed.");
  }

  $file = $_FILES[$field];
  if ($file["size"] > 5 * 1024 * 1024) {
    throw new Exception("Image too large (max 5MB).");
  }

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file["tmp_name"]);

  $allowed = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/webp" => "webp",
  ];
  if (!isset($allowed[$mime])) {
    throw new Exception("Only JPG, PNG, WEBP allowed.");
  }

  $root = dirname(__DIR__);
  $targetDir = $root . "/uploads/" . $subdir;
  if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
  }

  $ext = $allowed[$mime];
  $name = bin2hex(random_bytes(16)) . "." . $ext;
  $dest = $targetDir . "/" . $name;

  if (!move_uploaded_file($file["tmp_name"], $dest)) {
    throw new Exception("Failed to save file.");
  }

  // Web path stored in DB
  return "uploads/" . $subdir . "/" . $name;
}

function safe_delete_upload(?string $webPath): void {
  if (!$webPath) return;
  // allow only uploads/ideas/* or uploads/gallery/*
  if (!preg_match('#^uploads/(ideas|gallery)/[a-f0-9]{32}\.(jpg|png|webp)$#i', $webPath)) return;
  $full = dirname(__DIR__) . "/" . $webPath;
  if (is_file($full)) @unlink($full);
}
