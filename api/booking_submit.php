<?php
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit;
}

/* =========================
   Helpers
========================= */
function tableHasColumn(PDO $pdo, string $table, string $col): bool {
  try {
    $st = $pdo->prepare("
      SELECT COUNT(*) c
      FROM INFORMATION_SCHEMA.COLUMNS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = ?
        AND COLUMN_NAME = ?
    ");
    $st->execute([$table, $col]);
    return (int)$st->fetchColumn() > 0;
  } catch (Throwable $e) {
    return false;
  }
}

function pickUpload(string $key): ?array {
  if (!isset($_FILES[$key])) return null;

  // single file input
  if (!is_array($_FILES[$key]["name"] ?? null)) {
    return [
      "name"     => $_FILES[$key]["name"] ?? "",
      "type"     => $_FILES[$key]["type"] ?? "",
      "tmp_name" => $_FILES[$key]["tmp_name"] ?? "",
      "error"    => $_FILES[$key]["error"] ?? UPLOAD_ERR_NO_FILE,
      "size"     => $_FILES[$key]["size"] ?? 0,
    ];
  }

  // multiple file input -> take first one
  $i = 0;
  return [
    "name"     => $_FILES[$key]["name"][$i] ?? "",
    "type"     => $_FILES[$key]["type"][$i] ?? "",
    "tmp_name" => $_FILES[$key]["tmp_name"][$i] ?? "",
    "error"    => $_FILES[$key]["error"][$i] ?? UPLOAD_ERR_NO_FILE,
    "size"     => $_FILES[$key]["size"][$i] ?? 0,
  ];
}

function saveBookingImage(array $file, int $bookingId): ?string {
  if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;

  $tmp  = (string)($file["tmp_name"] ?? "");
  $size = (int)($file["size"] ?? 0);

  if ($tmp === "" || !is_uploaded_file($tmp) || $size <= 0) return null;

  // limits
  $maxSize = 5 * 1024 * 1024; // 5MB
  if ($size > $maxSize) return null;

  // validate mime
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime  = (string)($finfo->file($tmp) ?: "");

  $ext = match ($mime) {
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/webp" => "webp",
    default      => null,
  };

  if (!$ext) return null;

  // folders
  $projectRoot = realpath(__DIR__ . "/.."); // /api/.. => project root
  if (!$projectRoot) return null;

  $dirAbs = $projectRoot . "/uploads/bookings/" . $bookingId;
  if (!is_dir($dirAbs)) {
    @mkdir($dirAbs, 0755, true);
  }
  if (!is_dir($dirAbs) || !is_writable($dirAbs)) return null;

  // filename
  $newName = "ref_" . date("Ymd_His") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
  $absPath = $dirAbs . "/" . $newName;

  // relative path saved in DB
  $relPath = "uploads/bookings/" . $bookingId . "/" . $newName;

  if (!move_uploaded_file($tmp, $absPath)) return null;

  return $relPath;
}

/* =========================
   Read inputs
========================= */
$full_name = trim($_POST["name"] ?? $_POST["full_name"] ?? "");
$phone     = trim($_POST["phone"] ?? "");
$email     = trim($_POST["email"] ?? "");
$service   = trim($_POST["service"] ?? "");

$date      = trim($_POST["date"] ?? $_POST["preferred_date"] ?? "");
$time      = trim($_POST["time"] ?? $_POST["time_slot"] ?? "");

$placement = trim($_POST["placement"] ?? "");
$size_info = trim($_POST["size_info"] ?? $_POST["size"] ?? ""); // ✅ save into size_info
$artist    = trim($_POST["artist"] ?? "");
$notes     = trim($_POST["notes"] ?? "");

$age_confirmed = isset($_POST["age_confirmed"]) ? 1 : 0;

/* =========================
   Validation
========================= */
if ($full_name === "" || $phone === "" || $email === "" || $service === "" || $date === "" || $time === "") {
  header("Location: ../booking.php?error=1");
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header("Location: ../booking.php?error=email");
  exit;
}

if ($age_confirmed !== 1) {
  header("Location: ../booking.php?error=age");
  exit;
}

/* =========================
   Insert booking + optional image
========================= */
try {
  $stmt = $pdo->prepare("
    INSERT INTO bookings
      (full_name, phone, email, service, preferred_date, time_slot, placement, size_info, artist, notes, age_confirmed, status)
    VALUES
      (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'PENDING')
  ");

  $stmt->execute([
    $full_name,
    $phone,
    $email,
    $service,
    $date,
    $time,
    $placement !== "" ? $placement : null,
    $size_info !== "" ? $size_info : null,
    $artist !== "" ? $artist : null,
    $notes !== "" ? $notes : null,
    $age_confirmed
  ]);

  $bookingId = (int)$pdo->lastInsertId();

  // ✅ support input name="ref" OR name="refs" (takes first)
  $file = pickUpload("ref") ?? pickUpload("refs");
  $imagePath = $file ? saveBookingImage($file, $bookingId) : null;

  // ✅ save file path if column exists + upload succeeded
  if ($imagePath && tableHasColumn($pdo, "bookings", "image_path")) {
    $pdo->prepare("UPDATE bookings SET image_path=? WHERE id=?")->execute([$imagePath, $bookingId]);
  }

  // ✅ PRG redirect prevents duplicates on refresh
  header("Location: ../booking.php?success=1");
  exit;

} catch (Throwable $e) {
  header("Location: ../booking.php?error=db");
  exit;
}
