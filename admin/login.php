<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/auth.php";

if (!empty($_SESSION["admin_id"])) {
  header("Location: dashboard.php");
  exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $pass  = $_POST["password"] ?? "";

  $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND status = 1 LIMIT 1");
  $stmt->execute([$email]);
  $admin = $stmt->fetch();

  if ($admin && password_verify($pass, $admin["password_hash"])) {
    $_SESSION["admin_id"] = (int)$admin["id"];
    $_SESSION["admin_name"] = $admin["full_name"];
    header("Location: dashboard.php");
    exit;
  } else {
    $error = "Invalid email or password.";
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    body{ background:#0b0b0d; color:#fff; }
    .card{ background:#0f0f12; border:1px solid #2a2a33; }
    .brand{ display:flex; align-items:center; gap:10px; }
    .dot{ width:12px; height:12px; border-radius:50%; background:#ffd54a; }
  </style>
</head>
<body>
  <div class="container py-5" style="max-width:520px">
    <div class="brand mb-3"><span class="dot"></span><h3 class="m-0">SHEN TATTOO Admin</h3></div>
    <p class="text-secondary">Login to manage Tattoo Ideas, Gallery, Bookings and Reviews.</p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="card card-body p-4">
      <label class="form-label">Email</label>
      <input class="form-control mb-3" name="email" type="email" required>

      <label class="form-label">Password</label>
      <input class="form-control mb-4" name="password" type="password" required>

      <button class="btn btn-warning w-100"><i class="ri-login-box-line"></i> Login</button>
    </form>
  </div>
</body>
</html>
