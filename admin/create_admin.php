<?php
// admin/create_admin.php (RUN ONCE THEN DELETE THIS FILE)
require_once __DIR__ . "/../config/db.php";

$full_name = "Admin";
$email = "admin@shentattoo.com";
$password = "ChangeMe@123"; // change after first login
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("SELECT id FROM admins WHERE email=? LIMIT 1");
$stmt->execute([$email]);
if ($stmt->fetch()) {
  echo "Admin already exists. Delete this file now.";
  exit;
}

$stmt = $pdo->prepare("INSERT INTO admins(full_name,email,password_hash) VALUES(?,?,?)");
$stmt->execute([$full_name, $email, $hash]);

echo "✅ Admin created.<br>Email: {$email}<br>Password: {$password}<br><br>IMPORTANT: Delete admin/create_admin.php now.";
