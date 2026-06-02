<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/auth.php";
require_admin();

$pageTitle = "Admin Dashboard";
$active = "dashboard";

$ideas = (int)$pdo->query("SELECT COUNT(*) c FROM tattoo_ideas")->fetch()["c"];
$gallery = (int)$pdo->query("SELECT COUNT(*) c FROM gallery_images")->fetch()["c"];
$bookingPending = (int)$pdo->query("SELECT COUNT(*) c FROM bookings WHERE status='PENDING'")->fetch()["c"];
$reviewPending = (int)$pdo->query("SELECT COUNT(*) c FROM reviews WHERE status='PENDING'")->fetch()["c"];

$latestBookings = $pdo->query("SELECT id,full_name,service,preferred_date,time_slot,status,created_at FROM bookings ORDER BY id DESC LIMIT 8")->fetchAll();
$latestReviews = $pdo->query("SELECT id,full_name,rating,status,created_at FROM reviews ORDER BY id DESC LIMIT 8")->fetchAll();

require __DIR__ . "/partials/head.php";
?>
<div class="d-flex">
  <?php require __DIR__ . "/partials/sidebar.php"; ?>

  <main class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-0">Dashboard</h2>
        <div class="muted">Quick overview & pending approvals</div>
      </div>
      <a class="btn btn-outline-light" href="../index.php" target="_blank"><i class="ri-external-link-line"></i> Open Website</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card p-3">
          <div class="muted">Tattoo Ideas</div>
          <div class="fs-2 fw-bold"><?= $ideas ?></div>
          <a class="text-warning" href="ideas.php">Manage</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <div class="muted">Gallery Images</div>
          <div class="fs-2 fw-bold"><?= $gallery ?></div>
          <a class="text-warning" href="gallery.php">Manage</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <div class="muted">Pending Bookings</div>
          <div class="fs-2 fw-bold"><?= $bookingPending ?></div>
          <a class="text-warning" href="bookings.php">Review</a>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3">
          <div class="muted">Pending Reviews</div>
          <div class="fs-2 fw-bold"><?= $reviewPending ?></div>
          <a class="text-warning" href="reviews.php">Review</a>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-lg-7">
        <div class="card p-3">
          <h5 class="mb-3">Latest Bookings</h5>
          <div class="table-responsive">
            <table class="table table-dark table-striped align-middle mb-0">
              <thead><tr><th>#</th><th>Name</th><th>Service</th><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach($latestBookings as $b): ?>
                  <tr>
                    <td><?= (int)$b["id"] ?></td>
                    <td><?= htmlspecialchars($b["full_name"]) ?></td>
                    <td><?= htmlspecialchars($b["service"]) ?></td>
                    <td><?= htmlspecialchars($b["preferred_date"]) ?> (<?= htmlspecialchars($b["time_slot"]) ?>)</td>
                    <td><span class="badge bg-<?= $b["status"]==='PENDING'?'warning':($b["status"]==='APPROVED'?'success':'danger') ?> text-dark"><?= htmlspecialchars($b["status"]) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card p-3">
          <h5 class="mb-3">Latest Reviews</h5>
          <div class="table-responsive">
            <table class="table table-dark table-striped align-middle mb-0">
              <thead><tr><th>#</th><th>Name</th><th>Rating</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach($latestReviews as $r): ?>
                  <tr>
                    <td><?= (int)$r["id"] ?></td>
                    <td><?= htmlspecialchars($r["full_name"]) ?></td>
                    <td><?= str_repeat("★", (int)$r["rating"]) ?></td>
                    <td><span class="badge bg-<?= $r["status"]==='PENDING'?'warning':($r["status"]==='APPROVED'?'success':'secondary') ?> text-dark"><?= htmlspecialchars($r["status"]) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>
<?php require __DIR__ . "/partials/foot.php"; ?>
