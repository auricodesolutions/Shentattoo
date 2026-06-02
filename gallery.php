<?php
require_once __DIR__ . "/config/db.php";

function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

// ✅ Fetch from DB
$imgs = [];
try {
  $st = $pdo->prepare("SELECT title, image_path FROM gallery_images WHERE status=1 ORDER BY id DESC");
  $st->execute();
  $imgs = $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
  $imgs = [];
}

// ✅ Make safe URL (supports saved paths like "uploads/..." or "/uploads/...")
function imgUrl($path){
  $path = trim((string)$path);
  if ($path === "") return "";
  // if already absolute http/https
  if (preg_match('~^https?://~i', $path)) return $path;
  // make root absolute
  return '/' . ltrim($path, '/');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Gallery | Shen Tattoo & Piercing Panadura</title>
  <meta name="description" content="Explore Shen Tattoo & Piercing gallery in Panadura. Browse tattoo designs, coverups, and studio work. See our latest ink styles and results." />
  <meta name="robots" content="index,follow,max-image-preview:large" />
  <link rel="canonical" href="https://shentattoo.com/gallery.php" />

  <meta property="og:type" content="website" />
  <meta property="og:title" content="Gallery | Shen Tattoo & Piercing" />
  <meta property="og:description" content="Explore our tattoo & piercing gallery. Latest ink work and designs." />
  <meta property="og:url" content="https://shentattoo.com/gallery.php" />
  <meta property="og:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Shen Tattoo & Piercing - Gallery" />
  <meta property="og:site_name" content="Shen Tattoo & Piercing" />
  <meta property="og:locale" content="en_LK" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Gallery | Shen Tattoo & Piercing" />
  <meta name="twitter:description" content="Explore our tattoo gallery in Panadura." />
  <meta name="twitter:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />

  <!-- Favicons -->
  <link rel="icon" href="/favicon.ico" sizes="any" />
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <meta name="theme-color" content="#0b0b0f" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />

  <!-- (Optional) your global styles if you want -->
  <!-- <link rel="stylesheet" href="/styles.css" /> -->

  <style>
    /* ✅ SAME DESIGN AS YOUR BEST VERSION */

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background: #1a1a1a;
      color: #ffffff;
    }

    .gallery-header { text-align: center; padding: 40px 20px 20px; }

    .gallery-header h1 {
      font-size: clamp(2rem, 5vw, 3rem);
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .gallery-header p { color: #6c757d; font-size: 1rem; }

    .text-center { text-align: center; margin: 20px 0 40px; }

    .btn-explore {
      display: inline-block;
      padding: 12px 32px;
      font-size: 1rem;
      font-weight: 600;
      text-transform: uppercase;
      color: #fff;
      background: linear-gradient(135deg, #111, #444);
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    }

    .btn-explore:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 8px 20px rgba(241, 240, 240, 0.4);
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
      max-width: 1200px;
      margin: auto;
    }

    .gallery-grid figure {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: pointer;
    }

    .gallery-grid img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .gallery-grid figure:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    /* ✅ Lightbox Overlay (CSS only) */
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

    /* Empty message styling */
    .empty-msg{
      grid-column: 1 / -1;
      text-align: center;
      color: #aaa;
      padding: 20px 0 40px;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header class="gallery-header">
    <h1>Our Ink Gallery</h1>
    <p>A showcase of artistry, passion, and permanent stories.</p>
  </header>

  <!-- Back Button -->
  <div class="text-center">
    <a href="index.php" class="btn-explore">Back to Home</a>
  </div>

  <!-- Gallery Grid (DB) -->
  <section class="gallery-grid">
    <?php if(!count($imgs)): ?>
      <div class="empty-msg">No gallery images yet. Add from admin dashboard.</div>
    <?php else: ?>
      <?php foreach($imgs as $i => $it): ?>
        <?php
          $id = "img" . ($i + 1);
          $full = imgUrl($it["image_path"] ?? "");
          $title = (string)($it["title"] ?? "");
          if ($full === "") continue;
        ?>
        <figure>
          <a href="#<?= h($id) ?>">
            <img src="<?= h($full) ?>" alt="<?= h($title ?: "Tattoo") ?>">
          </a>
        </figure>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <!-- Lightbox Items (DB) -->
  <?php foreach($imgs as $i => $it): ?>
    <?php
      $id = "img" . ($i + 1);
      $full = imgUrl($it["image_path"] ?? "");
      $title = (string)($it["title"] ?? "");
      if ($full === "") continue;
    ?>
    <div id="<?= h($id) ?>" class="lightbox" aria-label="Image preview">
      <a href="#" class="lightbox-close" aria-label="Close">&times;</a>
      <img src="<?= h($full) ?>" alt="<?= h($title ?: "Tattoo") ?>">
    </div>
  <?php endforeach; ?>

</body>
</html>
