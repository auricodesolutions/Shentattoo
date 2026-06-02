<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/csrf.php";
require_admin();

$pageTitle = "Reviews";
$active = "reviews";

/* ---------------- Helpers ---------------- */
function h($s) { return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

function shorten($text, $max = 120) {
  $text = trim((string)$text);
  if ($text === "") return "";
  if (function_exists("mb_strimwidth")) return mb_strimwidth($text, 0, $max, "...");
  return (strlen($text) > $max) ? (substr($text, 0, $max - 3) . "...") : $text;
}

function badgeBg($status) {
  $s = strtoupper((string)$status);
  return $s === "APPROVED" ? "success" : ($s === "HIDDEN" ? "secondary" : "warning");
}
function badgeText($status) {
  $s = strtoupper((string)$status);
  return $s === "PENDING" ? "text-dark" : "text-white";
}

/* ---------------- Filter ---------------- */
$allowedFilters = ["ALL", "APPROVED", "HIDDEN", "PENDING"];
$filter = strtoupper(trim($_GET["status"] ?? "ALL"));
if (!in_array($filter, $allowedFilters, true)) $filter = "ALL";

/* ---------------- Flash msg ---------------- */
$msgKey = $_GET["msg"] ?? "";
$msg = "";
if ($msgKey === "shown")  $msg = "✅ Review set to APPROVED (visible on website).";
if ($msgKey === "hidden") $msg = "✅ Review hidden (not visible on website).";
if ($msgKey === "deleted") $msg = "✅ Review deleted.";

/* ---------------- POST actions ---------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  csrf_check();

  $do  = $_POST["do"] ?? "";
  $rid = (int)($_POST["id"] ?? 0);

  if ($rid > 0) {
    if ($do === "show") {
      $pdo->prepare("UPDATE reviews SET status='APPROVED' WHERE id=?")->execute([$rid]);
      $msgKey = "shown";
    } elseif ($do === "hide") {
      $pdo->prepare("UPDATE reviews SET status='HIDDEN' WHERE id=?")->execute([$rid]);
      $msgKey = "hidden";
    } elseif ($do === "delete") {
      // delete image file if exists
      $img = $pdo->prepare("SELECT image_path FROM reviews WHERE id=?");
      $img->execute([$rid]);
      $path = (string)($img->fetchColumn() ?? "");

      if ($path) {
        $fs = __DIR__ . "/.." . $path; // /admin -> project root
        if (is_file($fs)) @unlink($fs);
      }

      $pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([$rid]);
      $msgKey = "deleted";
    }
  }

  $qs = http_build_query(["status" => $filter, "msg" => $msgKey]);
  header("Location: reviews.php?$qs");
  exit;
}

/* ---------------- Counts ---------------- */
$counts = ["APPROVED" => 0, "HIDDEN" => 0, "PENDING" => 0];
$cntRows = $pdo->query("SELECT status, COUNT(*) c FROM reviews GROUP BY status")->fetchAll();
foreach ($cntRows as $r) {
  $k = strtoupper((string)$r["status"]);
  if (!isset($counts[$k])) $counts[$k] = 0;
  $counts[$k] = (int)$r["c"];
}

/* ---------------- Load rows ---------------- */
$where = "";
$params = [];
if ($filter !== "ALL") {
  $where = "WHERE status=?";
  $params[] = $filter;
}
$stmt = $pdo->prepare("SELECT id, full_name, rating, review_text, image_path, status, created_at FROM reviews $where ORDER BY id DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . "/partials/head.php";
?>

<div class="d-flex">
  <?php require __DIR__ . "/partials/sidebar.php"; ?>

  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-0">Reviews</h2>
        <div class="muted">Reviews are <b>APPROVED</b> by default (visible). You can <b>Hide</b> or <b>Delete</b>.</div>
      </div>

      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-outline-light <?= $filter==='ALL'?'active':'' ?>" href="reviews.php?status=ALL">All</a>
        <a class="btn btn-outline-success <?= $filter==='APPROVED'?'active':'' ?>" href="reviews.php?status=APPROVED">
          Approved (<?= (int)($counts["APPROVED"] ?? 0) ?>)
        </a>
        <a class="btn btn-outline-secondary <?= $filter==='HIDDEN'?'active':'' ?>" href="reviews.php?status=HIDDEN">
          Hidden (<?= (int)($counts["HIDDEN"] ?? 0) ?>)
        </a>
        <?php if (!empty($counts["PENDING"])): ?>
          <a class="btn btn-outline-warning <?= $filter==='PENDING'?'active':'' ?>" href="reviews.php?status=PENDING">
            Pending (<?= (int)$counts["PENDING"] ?>)
          </a>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="alert alert-info"><?= h($msg) ?></div>
    <?php endif; ?>

    <div class="card p-3">
      <h5 class="mb-3">Review List</h5>

      <?php if (!count($rows)): ?>
        <div class="text-secondary">No reviews found for this filter.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-dark table-striped align-middle mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Status</th>
                <th style="min-width: 260px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($rows as $r):
                $id = (int)$r["id"];
                $status = strtoupper((string)$r["status"]);
                $isApproved = ($status === "APPROVED");
                $isHidden   = ($status === "HIDDEN");
                $img = trim((string)($r["image_path"] ?? ""));
              ?>
                <tr>
                  <td><?= $id ?></td>
                  <td>
                    <?php if ($img): ?>
                      <img src="<?= h($img) ?>" alt="Review image" style="width:42px;height:42px;object-fit:cover;border-radius:10px;">
                    <?php else: ?>
                      <span class="text-secondary">—</span>
                    <?php endif; ?>
                  </td>
                  <td><?= h($r["full_name"]) ?></td>
                  <td><?= str_repeat("★", (int)$r["rating"]) ?></td>
                  <td style="max-width:420px"><?= h(shorten($r["review_text"], 120)) ?></td>
                  <td>
                    <span class="badge bg-<?= badgeBg($status) ?> <?= badgeText($status) ?>">
                      <?= h($status) ?>
                    </span>
                  </td>
                  <td>
                    <div class="d-flex flex-wrap gap-2">

                      <form method="post" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="do" value="show">
                        <button class="btn btn-sm btn-success" <?= $isApproved ? "disabled" : "" ?>>Show</button>
                      </form>

                      <form method="post" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="do" value="hide">
                        <button class="btn btn-sm btn-secondary" <?= $isHidden ? "disabled" : "" ?>>Hide</button>
                      </form>

                      <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#m<?= $id ?>">View</button>

                      <form method="post" class="d-inline" onsubmit="return confirm('Delete this review?')">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <input type="hidden" name="do" value="delete">
                        <button class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </div>

                    <div class="modal fade" id="m<?= $id ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content bg-black border-secondary">
                          <div class="modal-header border-secondary">
                            <h5 class="modal-title">Review #<?= $id ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div class="mb-2"><span class="muted">Name:</span> <b><?= h($r["full_name"]) ?></b></div>
                            <div class="mb-2"><span class="muted">Rating:</span> <?= str_repeat("★", (int)$r["rating"]) ?></div>
                            <div class="mb-2"><span class="muted">Status:</span> <?= h($status) ?></div>
                            <div class="mb-2"><span class="muted">Created:</span> <?= h($r["created_at"] ?? "") ?></div>

                            <?php if ($img): ?>
                              <hr class="border-secondary">
                              <div class="mb-3">
                                <div class="muted mb-2">Image:</div>
                                <img src="<?= h($img) ?>" alt="Review image" style="max-width:100%;border-radius:14px;">
                              </div>
                            <?php endif; ?>

                            <hr class="border-secondary">
                            <div style="white-space:pre-wrap"><?= h($r["review_text"]) ?></div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

  </main>
</div>

<?php require __DIR__ . "/partials/foot.php"; ?>
