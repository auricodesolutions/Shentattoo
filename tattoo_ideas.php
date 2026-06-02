<?php
require_once __DIR__ . "/config/db.php";

function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

// ✅ Fetch from DB
$ideas = [];
try {
  $st = $pdo->prepare("SELECT title, image_path FROM tattoo_ideas WHERE status=1 ORDER BY id DESC LIMIT 20");
  $st->execute();
  $ideas = $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
  $ideas = [];
}

// ✅ Make safe URL (supports saved paths like "uploads/..." or "/uploads/...")
function imgUrl($path){
  $path = trim((string)$path);
  if ($path === "") return "";
  if (preg_match('~^https?://~i', $path)) return $path;
  return '/' . ltrim($path, '/');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Tattoo Ideas | Shen Tattoo & Piercing Panadura</title>
  <meta name="description" content="Discover tattoo ideas at Shen Tattoo & Piercing in Panadura. Browse styles and inspiration, then book your session." />
  <meta name="robots" content="index,follow,max-image-preview:large" />
  <link rel="canonical" href="https://shentattoo.com/tattoo_ideas.php" />

  <meta property="og:type" content="website" />
  <meta property="og:title" content="Tattoo Ideas | Shen Tattoo & Piercing" />
  <meta property="og:description" content="Browse tattoo ideas, styles, and inspiration. Book your design session in Panadura." />
  <meta property="og:url" content="https://shentattoo.com/tattoo_ideas.php" />
  <meta property="og:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Shen Tattoo & Piercing - Tattoo Ideas" />
  <meta property="og:site_name" content="Shen Tattoo & Piercing" />
  <meta property="og:locale" content="en_LK" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Tattoo Ideas | Shen Tattoo & Piercing" />
  <meta name="twitter:description" content="Browse tattoo ideas and inspiration in Panadura." />
  <meta name="twitter:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />

  <!-- Favicons -->
  <link rel="icon" href="/favicon.ico" sizes="any" />
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <meta name="theme-color" content="#0b0b0f" />

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Remix Icons (kept) -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* ✅ SAME DESIGN AS YOUR BEST VERSION (no Lightbox) */
    body {
      font-family: 'Inter', sans-serif;
      background: #fff;
      color: #111;
    }
    h1,h2,h3,h4 {
      font-family: 'Bebas Neue', sans-serif;
      letter-spacing: 1px;
    }
    .page-header {
      text-align: center;
      padding: 80px 20px 40px;
      background: #222;
      margin-bottom: 10px;
    }
    .page-header h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .idea-card {
      border-radius: 16px;
      overflow: hidden;
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .idea-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .idea-card img {
      width: 100%;
      height: 280px;
      object-fit: cover;
    }
    .idea-card-body {
      padding: 20px;
    }
    .idea-card-body h5 {
      margin-bottom: 10px;
      font-family: 'Bebas Neue', sans-serif;
      font-size: 1.5rem;
    }
    .btn-dark {
      background-color: #000;
      border-radius: 30px;
      padding: 10px 25px;
      font-weight: 600;
      transition: background .3s;
    }
    .btn-dark:hover {
      background-color: #444;
    }

    /* ✅ CSS Lightbox like Gallery (no JS) */
    .lightbox {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.9);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 999;
      padding: 24px;
    }
    .lightbox img {
      max-width: 90%;
      max-height: 80%;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
    .lightbox:target { display: flex; }
    .lightbox-close {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 2rem;
      color: #fff;
      text-decoration: none;
      line-height: 1;
    }

    .empty-msg{
      color:#6c757d;
      text-align:center;
      padding: 24px 0 60px;
    }
  </style>
</head>

<body>

<!-- Header -->
<header class="page-header text-white d-flex align-items-center" style="background: linear-gradient(180deg, #111 0%, #222 100%); min-height: 280px;">
  <div class="container text-center">
    <h1 class="display-4 fw-bold">TATTOO IDEAS</h1>
    <p class="lead text-light">From minimal linework to bold Polynesian — find inspiration for your next tattoo.</p>
    <a href="index.php" class="btn btn-outline-light mt-3">← Home</a>
  </div>
</header>

<!-- ✅ Ideas from DB (same layout like your best version) -->
<div class="container pb-5">
  <div class="row g-4">
    <?php if(!count($ideas)): ?>
      <div class="col-12">
        <div class="empty-msg">No tattoo ideas added yet. Add from admin dashboard.</div>
      </div>
    <?php else: ?>
      <?php foreach($ideas as $i => $it): ?>
        <?php
          $id = "idea" . ($i + 1);
          $full = imgUrl($it["image_path"] ?? "");
          $title = (string)($it["title"] ?? "");
          if ($full === "") continue;
        ?>
        <div class="col-md-4">
          <div class="card idea-card">
            <!-- click -> open CSS lightbox -->
            <a href="#<?= h($id) ?>" style="display:block;">
              <img src="<?= h($full) ?>" alt="<?= h($title ?: "Tattoo idea") ?>">
            </a>
            <div class="idea-card-body">
              <h5><?= h($title ?: "Tattoo Idea") ?></h5>
              <p>Tap image to view.</p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Call to Action (same as your best version) -->
<section class="text-center py-5 bg-light">
  <h2>Ready to Get Inked?</h2>
  <p class="mb-4">Book a free consultation and let us bring your tattoo idea to life.</p>
</section>

<!-- ✅ CSS Lightbox Items (DB) -->
<?php foreach($ideas as $i => $it): ?>
  <?php
    $id = "idea" . ($i + 1);
    $full = imgUrl($it["image_path"] ?? "");
    $title = (string)($it["title"] ?? "");
    if ($full === "") continue;
  ?>
  <div id="<?= h($id) ?>" class="lightbox" aria-label="Image preview">
    <a href="#" class="lightbox-close" aria-label="Close">&times;</a>
    <img src="<?= h($full) ?>" alt="<?= h($title ?: "Tattoo idea") ?>">
  </div>
<?php endforeach; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
