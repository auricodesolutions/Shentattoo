<?php
// admin/partials/sidebar.php
$active = $active ?? "";
?>
<aside class="sidebar p-3">
  <a class="brand mb-3" href="dashboard.php">
    <span class="dot"></span>
    <div>
      <b>SHEN TATTOO</b><div class="muted" style="font-size:12px;">Admin Dashboard</div>
    </div>
  </a>

  <div class="pill mb-3">Hello, <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin") ?></div>

  <nav class="d-grid gap-1">
    <a class="side-link <?= $active==='dashboard'?'active':'' ?>" href="dashboard.php"><i class="ri-dashboard-3-line"></i> Dashboard</a>
    <a class="side-link <?= $active==='ideas'?'active':'' ?>" href="ideas.php"><i class="ri-lightbulb-flash-line"></i> Tattoo Ideas</a>
    <a class="side-link <?= $active==='gallery'?'active':'' ?>" href="gallery.php"><i class="ri-image-line"></i> Gallery</a>
    <a class="side-link <?= $active==='bookings'?'active':'' ?>" href="bookings.php"><i class="ri-calendar-check-line"></i> Bookings</a>
    <a class="side-link <?= $active==='reviews'?'active':'' ?>" href="reviews.php"><i class="ri-star-smile-line"></i> Reviews</a>
    <a class="side-link" href="logout.php"><i class="ri-logout-box-line"></i> Logout</a>
  </nav>

  <div class="mt-4 muted" style="font-size:12px;">
    Upload folders:<br>
    <code class="text-white">/uploads/ideas</code><br>
    <code class="text-white">/uploads/gallery</code>
  </div>
</aside>
