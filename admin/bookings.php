<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/csrf.php";
require_admin();

$pageTitle = "Bookings";
$active = "bookings";
$msg = "";

$action = $_GET["action"] ?? "";
$id     = (int)($_GET["id"] ?? 0);
$filter = $_GET["status"] ?? "ALL";

/* =========================
   Helpers
========================= */
function h($s) {
  return htmlspecialchars((string)($s ?? ""), ENT_QUOTES, "UTF-8");
}
function waNumber($phone) {
  return preg_replace('/\D+/', '', (string)$phone);
}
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
function toPublicUrl(?string $path): string {
  $path = (string)$path;
  if ($path === "") return "";
  // make it root absolute: /uploads/...
  return "/" . ltrim($path, "/");
}
function safeDeleteBookingImage(?string $relPath): void {
  if (!$relPath) return;

  // allow delete only inside uploads/bookings/
  $relPath = ltrim((string)$relPath, "/");
  if (strpos($relPath, "uploads/bookings/") !== 0) return;

  $projectRoot = realpath(__DIR__ . "/.."); // /admin/.. => project root
  if (!$projectRoot) return;

  $abs = $projectRoot . "/" . $relPath;
  if (is_file($abs)) {
    @unlink($abs);
  }

  // try remove empty folder (uploads/bookings/{id}/)
  $dir = dirname($abs);
  if (is_dir($dir)) {
    $files = @scandir($dir);
    if (is_array($files)) {
      $files = array_diff($files, [".", ".."]);
      if (count($files) === 0) {
        @rmdir($dir);
      }
    }
  }
}

/* =========================
   Detect optional image column
========================= */
$hasImage = tableHasColumn($pdo, "bookings", "image_path");

/* =========================
   POST actions (Approve/Reject/Delete)
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  csrf_check();

  $do  = $_POST["do"] ?? "";
  $bid = (int)($_POST["id"] ?? 0);

  if ($bid > 0 && $do === "approve") {
    $pdo->prepare("UPDATE bookings SET status='APPROVED' WHERE id=?")->execute([$bid]);
    $msg = "✅ Booking approved.";

  } elseif ($bid > 0 && $do === "reject") {
    $pdo->prepare("UPDATE bookings SET status='REJECTED' WHERE id=?")->execute([$bid]);
    $msg = "✅ Booking rejected.";

  } elseif ($bid > 0 && $do === "delete") {

    // ✅ delete image file too (if column exists)
    if ($hasImage) {
      $st = $pdo->prepare("SELECT image_path FROM bookings WHERE id=?");
      $st->execute([$bid]);
      $img = $st->fetchColumn();
      safeDeleteBookingImage($img ? (string)$img : null);
    }

    $pdo->prepare("DELETE FROM bookings WHERE id=?")->execute([$bid]);
    $msg = "✅ Booking deleted.";
  }

  // ✅ Prevent double action on refresh (PRG pattern)
  $q = http_build_query([
    "status" => $filter,
    "msg"    => $msg,
  ]);
  header("Location: bookings.php?$q");
  exit;
}

// ✅ show msg after redirect
if (!$msg && isset($_GET["msg"])) $msg = (string)$_GET["msg"];

/* =========================
   Filter list
========================= */
$where = "";
$params = [];
if (in_array($filter, ["PENDING", "APPROVED", "REJECTED"], true)) {
  $where = "WHERE status=?";
  $params[] = $filter;
}

$stmt = $pdo->prepare("SELECT * FROM bookings {$where} ORDER BY id DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   View single booking
========================= */
$view = null;
if ($action === "view" && $id > 0) {
  $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=?");
  $stmt->execute([$id]);
  $view = $stmt->fetch(PDO::FETCH_ASSOC);
}

require __DIR__ . "/partials/head.php";
?>

<div class="d-flex">
  <?php require __DIR__ . "/partials/sidebar.php"; ?>

  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-0">Bookings</h2>
        <div class="muted">Visitors submit bookings → approve / reject from here.</div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-light <?= $filter==='ALL'?'active':'' ?>" href="bookings.php?status=ALL">All</a>
        <a class="btn btn-outline-warning <?= $filter==='PENDING'?'active':'' ?>" href="bookings.php?status=PENDING">Pending</a>
        <a class="btn btn-outline-success <?= $filter==='APPROVED'?'active':'' ?>" href="bookings.php?status=APPROVED">Approved</a>
        <a class="btn btn-outline-danger <?= $filter==='REJECTED'?'active':'' ?>" href="bookings.php?status=REJECTED">Rejected</a>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-info"><?= h($msg) ?></div>
    <?php endif; ?>

    <?php if ($view): ?>
      <?php
        $imgPath = $hasImage ? ($view["image_path"] ?? "") : "";
        $imgUrl  = $imgPath ? toPublicUrl($imgPath) : "";
      ?>
      <div class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Booking #<?= (int)$view["id"] ?></h5>
          <a class="btn btn-sm btn-outline-light" href="bookings.php?status=<?= h($filter) ?>">Close</a>
        </div>

        <hr>

        <div class="row g-3">
          <div class="col-md-4">
            <div class="muted">Name</div>
            <div class="fw-bold"><?= h($view["full_name"]) ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Phone</div>
            <div class="fw-bold"><?= h($view["phone"]) ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Email</div>
            <div class="fw-bold"><?= h($view["email"]) ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Service</div>
            <div class="fw-bold"><?= h($view["service"]) ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Date / Time</div>
            <div class="fw-bold"><?= h($view["preferred_date"]) ?> (<?= h($view["time_slot"]) ?>)</div>
          </div>

          <div class="col-md-4">
            <div class="muted">Status</div>
            <div class="fw-bold"><?= h($view["status"]) ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Placement</div>
            <div><?= h($view["placement"] ?? "-") ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Size</div>
            <div><?= h($view["size_info"] ?? "-") ?></div>
          </div>

          <div class="col-md-4">
            <div class="muted">Artist</div>
            <div><?= h($view["artist"] ?? "-") ?></div>
          </div>

          <div class="col-12">
            <div class="muted">Notes</div>
            <div><?= nl2br(h($view["notes"] ?? "-")) ?></div>
          </div>

          <?php if ($hasImage): ?>
            <div class="col-12">
              <div class="muted">Reference Image</div>
              <?php if ($imgUrl): ?>
                <a href="<?= h($imgUrl) ?>" target="_blank" rel="noopener">
                  <img
                    src="<?= h($imgUrl) ?>"
                    alt="Booking reference"
                    style="max-width:260px; width:100%; height:auto; border-radius:12px; border:1px solid rgba(255,255,255,.12);"
                  />
                </a>
                <div class="mt-2">
                  <a class="btn btn-sm btn-outline-light" href="<?= h($imgUrl) ?>" target="_blank" rel="noopener">Open Full Image</a>
                </div>
              <?php else: ?>
                <div class="text-secondary">No image uploaded.</div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <hr>

        <div class="d-flex flex-wrap gap-2">
          <?php
            $wa = waNumber($view["phone"] ?? "");
            $clientName = $view["full_name"] ?? "there";
            $text = "Hi $clientName, your booking with Shen Tattoo is being reviewed.";
          ?>
          <?php if ($wa): ?>
            <a class="btn btn-success"
               href="https://wa.me/<?= h($wa) ?>?text=<?= urlencode($text) ?>"
               target="_blank" rel="noopener">
              <i class="ri-whatsapp-line"></i> WhatsApp Client
            </a>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="card p-3">
      <h5 class="mb-3">Booking List</h5>

      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Service</th>
              <th>Date</th>
              <?php if ($hasImage): ?><th>Image</th><?php endif; ?>
              <th>Status</th>
              <th style="width: 260px;">Actions</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!count($rows)): ?>
              <tr>
                <td colspan="<?= $hasImage ? 7 : 6 ?>" class="text-secondary">No bookings found.</td>
              </tr>
            <?php endif; ?>

            <?php foreach($rows as $r): ?>
              <?php
                $imgPathRow = $hasImage ? ($r["image_path"] ?? "") : "";
                $imgUrlRow  = $imgPathRow ? toPublicUrl($imgPathRow) : "";
              ?>
              <tr>
                <td><?= (int)$r["id"] ?></td>
                <td><?= h($r["full_name"]) ?></td>
                <td><?= h($r["service"]) ?></td>
                <td><?= h($r["preferred_date"]) ?> (<?= h($r["time_slot"]) ?>)</td>

                <?php if ($hasImage): ?>
                  <td>
                    <?php if ($imgUrlRow): ?>
                      <a class="btn btn-sm btn-outline-light" href="<?= h($imgUrlRow) ?>" target="_blank" rel="noopener">View</a>
                    <?php else: ?>
                      <span class="text-secondary">—</span>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>

                <td>
                  <?php
                    $st = $r["status"] ?? "PENDING";
                    $badge =
                      $st === "PENDING" ? "warning" :
                      ($st === "APPROVED" ? "success" : "danger");
                  ?>
                  <span class="badge bg-<?= $badge ?> text-dark"><?= h($st) ?></span>
                </td>

                <td>
                  <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-sm btn-info"
                       href="bookings.php?action=view&id=<?= (int)$r["id"] ?>&status=<?= h($filter) ?>">
                      View
                    </a>

                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                      <input type="hidden" name="do" value="approve">
                      <button class="btn btn-sm btn-success" <?= ($r["status"] ?? "")==='APPROVED'?'disabled':'' ?>>
                        Approve
                      </button>
                    </form>

                    <form method="post" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                      <input type="hidden" name="do" value="reject">
                      <button class="btn btn-sm btn-warning" <?= ($r["status"] ?? "")==='REJECTED'?'disabled':'' ?>>
                        Reject
                      </button>
                    </form>

                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this booking?')">
                      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                      <input type="hidden" name="do" value="delete">
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>
    </div>

  </main>
</div>

<?php require __DIR__ . "/partials/foot.php"; ?>
