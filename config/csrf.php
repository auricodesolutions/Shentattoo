<?php
// config/csrf.php
declare(strict_types=1);

function csrf_token(): string {
  if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
  }
  return $_SESSION["csrf_token"];
}

function csrf_check(): void {
  $t = $_POST["csrf_token"] ?? "";
  if (empty($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $t)) {
    http_response_code(403);
    die("CSRF token invalid.");
  }
}
