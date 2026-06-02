<?php
require_once __DIR__ . "/../config/auth.php";

// if already logged in → go dashboard
if (!empty($_SESSION["admin_id"])) {
  header("Location: dashboard.php");
  exit;
}

// not logged in → go login page
header("Location: login.php");
exit;
