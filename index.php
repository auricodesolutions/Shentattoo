<?php
require_once __DIR__ . "/config/db.php";

function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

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

function starsIcons($n){
  $n = (int)$n;
  $out = "";
  for($i=1;$i<=5;$i++){
    $out .= $i <= $n ? '<i class="ri-star-fill"></i>' : '<i class="ri-star-line"></i>';
  }
  return $out;
}

function safeFetchAll(PDO $pdo, string $sql, array $params = []): array {
  try {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC) ?: [];
  } catch (Throwable $e) {
    return [];
  }
}

function safeFetch(PDO $pdo, string $sql, array $params = []): array {
  try {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    return $row ?: [];
  } catch (Throwable $e) {
    return [];
  }
}

/* ============================
   ✅ NO SUCCESS POPUP / NO MESSAGE
   If someone comes with ?review=sent -> redirect to #reviews only
============================ */
if (isset($_GET["review"])) {
  header("Location: index.php#reviews");
  exit;
}
$reviewSent = false; // keep variable (if your HTML uses it), but always false

/* ============================
   ✅ DB: Tattoo ideas preview
============================ */
$ideasHasStatus = tableHasColumn($pdo, "tattoo_ideas", "status");
$ideasWhere = $ideasHasStatus ? "WHERE status=1" : "";
$ideaRows = safeFetchAll(
  $pdo,
  "SELECT title, image_path FROM tattoo_ideas $ideasWhere ORDER BY id DESC LIMIT 2"
);

/* ============================
   ✅ DB: Gallery carousel
============================ */
$galleryHasStatus = tableHasColumn($pdo, "gallery_images", "status");
$galleryWhere = $galleryHasStatus ? "WHERE status=1" : "";
$galleryRows = safeFetchAll(
  $pdo,
  "SELECT title, image_path FROM gallery_images $galleryWhere ORDER BY id DESC LIMIT 5"
);

/* ============================
   ✅ DB: Reviews summary + list (ONLY APPROVED)
============================ */
$reviewsHasStatus = tableHasColumn($pdo, "reviews", "status");
$reviewsWhere = $reviewsHasStatus ? "WHERE status='APPROVED'" : "";

$summary = safeFetch(
  $pdo,
  "SELECT COUNT(*) cnt, AVG(rating) avg_rating FROM reviews $reviewsWhere"
);

$reviewCount = (int)($summary["cnt"] ?? 0);
$avgRating   = (float)($summary["avg_rating"] ?? 0);

$distRows = safeFetchAll(
  $pdo,
  "SELECT rating, COUNT(*) cnt FROM reviews $reviewsWhere GROUP BY rating"
);

$dist = [1=>0,2=>0,3=>0,4=>0,5=>0];
foreach($distRows as $r){
  $rt = (int)($r["rating"] ?? 0);
  if($rt>=1 && $rt<=5) $dist[$rt] = (int)$r["cnt"];
}

$reviews = safeFetchAll(
  $pdo,
  "SELECT full_name, rating, review_text, image_path, created_at
   FROM reviews $reviewsWhere
   ORDER BY id DESC
   LIMIT 6"
);
?>



<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Shen Tattoo & Piercing Studio in Panadura | Tattoos & Piercing</title>
  <meta name="description" content="Shen Tattoo & Piercing Studio in Panadura, Sri Lanka. Custom tattoos, coverups, and safe body piercing with sterile tools. Book your appointment today." />
  <meta name="robots" content="index,follow,max-image-preview:large" />
  <link rel="canonical" href="https://shentattoo.com/" />

  <!-- Open Graph -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="Shen Tattoo & Piercing Studio in Panadura" />
  <meta property="og:description" content="Custom tattoos, coverups, and safe body piercing with sterile tools. Book now." />
  <meta property="og:url" content="https://shentattoo.com/" />
  <meta property="og:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Shen Tattoo & Piercing - Panadura" />
  <meta property="og:site_name" content="Shen Tattoo & Piercing" />
  <meta property="og:locale" content="en_LK" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Shen Tattoo & Piercing Studio in Panadura" />
  <meta name="twitter:description" content="Custom tattoos, coverups, and safe body piercing. Book now." />
  <meta name="twitter:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />

  <!-- Favicons -->
<link rel="icon" href="/favicon.ico" sizes="any" />
<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48x48.png" />
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
<link rel="manifest" href="/site.webmanifest" />
<meta name="theme-color" content="#0b0b0f" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />

  <!-- Vendor -->
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


  <!-- CSS -->
  <link rel="stylesheet" href="styles.css" />
  
  

  <!-- Local Business Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "TattooParlor",
    "name": "Shen Tattoo & Piercing",
    "url": "https://shentattoo.com/",
    "image": "https://shentattoo.com/assets/seo/og-image.jpg",
    "telephone": "+94769969918",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "03 Horana Rd",
      "addressLocality": "Panadura",
      "postalCode": "12500",
      "addressCountry": "LK"
    },
    "openingHoursSpecification": [{
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"],
      "opens": "10:30",
      "closes": "21:00"
    }],
    "sameAs": [
      "https://www.facebook.com/share/17uPGLVKVU/",
      "https://www.instagram.com/shentattoostudio?igsh=a3Bhd3FqZnQ1bmNl",
      "https://www.tiktok.com/@shentattoostudio?_r=1&_t=ZS-92KL9e85QEn"
    ]
  }
  </script>
</head>


<body class="is-loading">

  <!-- ✅ ORIGINAL PRELOADER (unchanged) -->
  <div id="preloader" class="pl" role="status" aria-label="Loading">
    <div class="pl__card">
      <div class="pl__ring" aria-hidden="true"></div>

      <div class="pl__brand">
        <img class="pl__logo" src="assets/logo.jpg" alt="Shen Tattoo" />
        <div class="pl__text">
          <div class="pl__name">SHEN TATTOO</div>
          <div class="pl__tag">Tattoo & Piercing Studio</div>
        </div>
      </div>

      <div class="pl__dots" aria-hidden="true">
        <span></span><span></span><span></span>
      </div>

      <div class="pl__hint">Loading your experience…</div>
    </div>
  </div>

  <!-- Top Bar (original) -->
  <header class="topbar" id="topbar">
    <div class="container topbar-inner">
      <a class="brand" href="#top" aria-label="Shen Tattoo & Piercing">
        <img class="brand-logo" src="assets/logo-removebg-preview.png" alt="Shen Tattoo logo">
        <div class="brand-text">
          <span class="brand-name">SHEN TATTOO</span>
          <span class="brand-sub">Tattoo • Piercing • Coverup</span>
        </div>
      </a>

      <nav class="nav-desktop" aria-label="Primary navigation">
        <a href="index.php" class="nav-link">Home</a>
        <a href="#tattoo-ideas" class="nav-link">Tattoo Ideas</a>
        <a href="#gallery" class="nav-link">Our Gallery</a>
        <a href="#about" class="nav-link">About Us</a>
        <a href="#reviews" class="nav-link">Reviews</a>
        <a href="#contact" class="btn btn-sm nav-cta">Contact Us</a>
      </nav>

      <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobileNav">
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="mobile-nav" id="mobileNav" aria-hidden="true">
      <div class="mobile-nav-card">
        <div class="mobile-nav-head">
          <span class="mobile-title">Menu</span>
          <button class="mobile-close" id="navClose" aria-label="Close menu">
            <i class="ri-close-line"></i>
          </button>
        </div>

        <div class="mobile-links">
          <a href="index.php" class="m-link">Home</a>
          <a href="#tattoo-ideas" class="m-link">Tattoo Ideas</a>
          <a href="#gallery" class="m-link">Our Gallery</a>
          <a href="#about" class="m-link">About Us</a>
          <a href="#reviews" class="m-link">Reviews</a>
          <a href="#contact" class="btn nav-mobile-cta">Contact Us</a>
        </div>
      </div>
    </div>
  </header>

  <!-- HERO (unchanged) -->
  <section class="hero section-dark" id="top">
    <div class="container hero-grid">
      <div class="hero-media">
        <div class="media-tile" data-animate>
          <img src="assets/@nonsalemwitch.jpeg" alt="Tattooed model closeup">
          <i class="accent-box"></i>
        </div>
        <div class="media-tile" data-animate>
          <img src="assets/portrait-tattooed-man.jpg" alt="Tattoo details">
          <i class="accent-box alt"></i>
        </div>
      </div>

      <div class="hero-copy">
        <p class="label">STORIES ON SKIN</p>
        <h1 class="mega" id="heroTitle">
          <span class="line">A TOUCH</span>
          <span class="line">OF <span class="ink">INK</span></span>
        </h1>

        <p class="muted">Tattoo & body piercing | craft, culture, and character since 2018.</p>

        <div class="hero-actions">
          <a href="https://wa.me/94769969918?text=Hi%20Shen%20Tattoo%20%26%20Piercing%2C%20I%20want%20to%20book%20an%20appointment."
             class="btn btn-lg btn-whatsapp" target="_blank" rel="noopener">
            <i class="ri-whatsapp-line"></i>
            Chat on WhatsApp
          </a>

          <a href="booking.php" class="btn btn-lg btn-ghost">
            Book an Appointment
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Category Strip (unchanged) -->
  <section class="category-strip">
    <div class="categories">
      <span>Full Sleeves</span>
      <span>Arm Tattoos</span>
      <span>Leg Tattoos</span>
      <span>Chest Tattoos</span>
      <span>Back Tattoos</span>
      <span>Neck Tattoos</span>
      <span>Minimal</span>

      <span>Full Sleeves</span>
      <span>Arm Tattoos</span>
      <span>Leg Tattoos</span>
      <span>Chest Tattoos</span>
      <span>Back Tattoos</span>
      <span>Neck Tattoos</span>
      <span>Minimal</span>
    </div>
  </section>

  <!-- ✅ Tattoo Ideas (DB) -->
  <section class="tattoo-ideas" id="tattoo-ideas">
    <div class="container ideas-wrap">
      <div class="ideas-text">
        <p class="label">STORIES ON SKIN</p>
        <h2 class="title">NEW <span class="highlight">TATTOO</span><br> IDEAS</h2>
        <p class="desc">
          Explore designs that speak your story from delicate fine-lines to bold tribal expressions.
        </p>
        <a href="tattoo_ideas.php" class="btn">Explore Designs</a>
      </div>

      <div class="ideas-images">
        <?php
          $fallbackIdeas = [
            ["title"=>"Tattoo Style 1","image_path"=>"assets/ideas/download (1).jpeg"],
            ["title"=>"Tattoo Style 2","image_path"=>"assets/ideas/download.jpeg"],
          ];
          $showIdeas = count($ideaRows) ? $ideaRows : $fallbackIdeas;
          foreach ($showIdeas as $row):
        ?>
          <div class="idea-img">
            <img src="<?= h($row["image_path"]) ?>" alt="<?= h($row["title"] ?: "Tattoo style") ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ✅ Gallery (DB) -->
  <section class="carousel-section" id="gallery">
    <div class="carousel-container">
      <div class="text-center mb-5">
        <h2 class="fw-bold display-5 text-uppercase tattoo-title">Our Gallery</h2>
        <p class="tattoo-subtitle">A showcase of artistry, passion, and permanent stories.</p>

        <p class="gallery-social-note">
          More project videos & images are on our
          <a href="https://facebook.com/yourpage" target="_blank" rel="noopener">Facebook</a>
          and
          <a href="https://tiktok.com/@yourpage" target="_blank" rel="noopener">TikTok</a>.
        </p>

        <div class="gallery-social-links">
          <a class="social-btn" href="https://www.facebook.com/share/17uPGLVKVU/" target="_blank" rel="noopener" aria-label="Facebook Page">
            <i class="ri-facebook-fill"></i> Facebook
          </a>
          <a class="social-btn" href="https://www.tiktok.com/@shentattoostudio?_r=1&_t=ZS-92KL9e85QEn" target="_blank" rel="noopener" aria-label="TikTok Page">
            <i class="ri-tiktok-fill"></i> TikTok
          </a>
        </div>
      </div>

      <div class="carousel" id="carousel">
        <?php
          $fallbackGallery = [
            ["title"=>"Tattoo 1","image_path"=>"assets/Gallery/img8.jpeg"],
            ["title"=>"Tattoo 2","image_path"=>"assets/Gallery/img10.jpeg"],
            ["title"=>"Tattoo 3","image_path"=>"assets/Gallery/img11.jpeg"],
            ["title"=>"Tattoo 4","image_path"=>"assets/Gallery/img13.jpeg"],
            ["title"=>"Tattoo 5","image_path"=>"assets/Gallery/img16.jpg"],
          ];
          $showGallery = count($galleryRows) ? $galleryRows : $fallbackGallery;
          foreach ($showGallery as $i=>$row):
        ?>
          <div class="carousel-item">
            <img src="<?= h($row["image_path"]) ?>" alt="<?= h($row["title"] ?: ("Tattoo ".($i+1))) ?>">
          </div>
        <?php endforeach; ?>
      </div>

      <button class="carousel-btn prev" id="prev">&#10094;</button>
      <button class="carousel-btn next" id="next">&#10095;</button>
    </div>

    <div class="text-center">
      <a href="gallery.php" class="btn-explore">Explore More</a>
    </div>
  </section>

  <!-- PIERCING (unchanged) -->
  <section class="piercing" id="piercing">
    <div class="container piercing-grid">
      <div class="piercing-copy">
        <h3 class="label">STERILE • SAFE • STYLISH</h3>
        <h2 class="h1">PROFESSIONAL<br>PIERCING</h2>
        <ul class="ticks">
          <li>Single-use needles & hospital-grade sterilization</li>
          <li>Hypoallergenic jewelry (316L steel, titanium, gold)</li>
          <li>Lobe, helix, tragus, conch, cartilage & nose</li>
          <li>Clear aftercare guide & follow-up</li>
        </ul>
        <div class="actions">
          <a class="btn" href="booking.php">Book Piercing</a>
        </div>
      </div>

      <div class="piercing-media" data-animate>
        <div class="pg-grid">
          <figure class="pg-tile pg-tall">
            <img loading="lazy" src="assets/piercing.png" alt="Piercing setup">
          </figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT (unchanged) -->
  <section class="about about-alt" id="about">
    <div class="container about-wrap">
      <div class="about-copy">
        <p class="label">ABOUT US</p>
        <h2 class="h1 tight">Skin Stories, Crafted Right</h2>
        <p class="lead">
          We’re a Panadura-based <strong>tattoo & body piercing</strong> studio focused on
          craftsmanship, hygiene, and making designs that feel like you.
        </p>

        <ul class="about-list">
          <li>Custom designs | fine line to bold Polynesian</li>
          <li>Single-use needles & medical-grade sterilization</li>
          <li>Clear aftercare & friendly follow-ups</li>
        </ul>

        <div class="about-stats alt">
          <div><div class="num">1000+</div><div class="meta">Clients inked</div></div>
          <div><div class="num">4+ yrs</div><div class="meta">Experience</div></div>
          <div><div class="num">100%</div><div class="meta">Sterile tools</div></div>
        </div>
      </div>

      <div class="about-gallery">
        <img src="assets/about/owner.jpg" alt="Tattoo Work 1">
        <div class="video-wrapper">
          <video src="assets/about/work1.mp4" autoplay muted loop playsinline></video>
        </div>
        <img src="assets/about/shop1.jpg" alt="Tattoo Work 3">
        <img src="assets/about/download.jpeg" alt="Tattoo Work 4">
      </div>
    </div>
  </section>

  
  
 <!-- ✅ REVIEWS (DB: only APPROVED) -->
<section class="reviews" id="reviews">
  <div class="container">
    <div class="reviews-head" data-animate>
      <h2 class="h1">Client Reviews</h2>
      <p class="muted">Real stories from clients — tattoo & piercing experiences.</p>

      <p class="muted">
        Looking for a trusted tattoo studio in Panadura? Read real client reviews and explore our latest work in the
        <a href="#gallery">gallery</a>.
      </p>
    </div>

    <?php if($reviewSent): ?>
      <div class="alert alert-success">✅ Review submitted and added!</div>
    <?php endif; ?>

    <div class="rating-wrap" data-animate>
      <div class="rating-summary">
        <div class="avg">
          <div class="avg-num" id="avgNum"><?= number_format($avgRating, 1) ?></div>
          <div class="avg-stars" id="avgStars" aria-label="Average rating"><?= starsIcons((int)round($avgRating)) ?></div>
          <div class="avg-count"><span id="reviewCount"><?= $reviewCount ?></span> reviews</div>
        </div>

        <div class="dist" id="ratingDist">
          <?php
            for($s=5;$s>=1;$s--){
              $count = $dist[$s] ?? 0;
              $pct = $reviewCount ? round(($count/$reviewCount)*100) : 0;
              echo '
              <div class="row">
                <div class="label">'.$s.'★</div>
                <div class="bar"><div class="fill" style="width:'.$pct.'%"></div></div>
                <div class="num">'.$count.'</div>
              </div>';
            }
          ?>
        </div>
      </div>

      <div class="rating-actions">
        <div class="filters" id="ratingFilters">
          <button class="chip active" data-filter="all">All</button>
          <button class="chip" data-filter="5">5★</button>
          <button class="chip" data-filter="4">4★</button>
          <button class="chip" data-filter="3">3★</button>
          <button class="chip" data-filter="2">2★</button>
          <button class="chip" data-filter="1">1★</button>
        </div>

        <button type="button" class="btn btn-sm" id="openReviewForm">
          <i class="ri-edit-2-line"></i> Write a Review
        </button>
      </div>
    </div>

    <div class="review-grid" id="reviewGrid" data-animate>
      <?php if(!count($reviews)): ?>
        <div class="text-secondary">No reviews yet.</div>
      <?php else: ?>
        <?php foreach($reviews as $r): ?>
          <article class="review-card" data-rating="<?= (int)$r["rating"] ?>">
            <div class="r-head">
              <div class="r-author"><?= h($r["full_name"]) ?></div>
              <div class="r-rating" aria-label="<?= (int)$r["rating"] ?> out of 5">
                <?= starsIcons((int)$r["rating"]) ?>
              </div>
            </div>

            <p class="r-text"><?= h($r["review_text"]) ?></p>

            <?php if(!empty($r["image_path"])): ?>
              <a class="r-photo" href="<?= h($r["image_path"]) ?>" rel="noopener">
                <img src="<?= h($r["image_path"]) ?>" alt="Client review image" loading="lazy">
                <span class="zoom-badge" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
              </a>
            <?php endif; ?>

            <div class="r-meta">
              <?= h(date("M d, Y", strtotime($r["created_at"] ?? "now"))) ?>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="center">
      <button class="btn" id="loadMoreReviews" style="display:none;">
        <i class="ri-add-line"></i> Load more
      </button>
    </div>

    <!-- ✅ Review dialog -->
    <dialog class="review-dialog" id="reviewDialog">
      <form method="post" id="reviewForm" class="review-form" action="api/review_submit.php" enctype="multipart/form-data">
        <div class="review-form-head">
          <h3>Write a Review</h3>
          <button type="button" class="dlg-close" id="closeReviewIcon" aria-label="Close">
            <i class="ri-close-line"></i>
          </button>
        </div>

        <label>Full Name
          <input name="name" required placeholder="e.g., Your Name" />
        </label>

        <label>Your Rating
          <div class="stars-input" id="starsInput" role="radiogroup" aria-label="Rating out of 5"></div>
          <input type="hidden" name="rating" id="ratingValue" required>
        </label>

        <label>Review
          <textarea name="text" rows="3" required placeholder="How was your experience?"></textarea>
        </label>

        <label>Image (optional)
          <input type="file" name="image" accept="image/*">
        </label>

        <img id="reviewImgPreview" class="review-preview" alt="Preview" style="display:none;">

        <div class="row">
          <button class="btn" type="submit"><i class="ri-send-plane-line"></i> Submit</button>
          <button class="btn btn-ghost" type="button" id="closeReviewForm">Cancel</button>
        </div>
      </form>
    </dialog>

  </div>
</section>

<!-- ✅ Review Image Zoom Modal (Lightbox) -->
<div class="img-modal" id="imgModal" aria-hidden="true">
  <div class="img-modal-inner" role="dialog" aria-modal="true" aria-label="Review image preview">
    <button class="img-modal-close" id="imgModalClose" type="button" aria-label="Close">
      <i class="ri-close-line"></i>
    </button>
    <img id="imgModalImg" alt="Review image">
  </div>
</div>


  
 <!-- CONTACT + MAP (EmailJS enabled + Payment box) -->
<section id="contact" class="contact-section">
  <div class="container contact-grid">
    <div class="contact-panel">
      <h2 class="h1">Contact Us</h2>
      <p class="muted">We usually reply within 24 hours.</p>

      <form id="contactForm" class="contact-form" novalidate>
        <!-- anti-spam honeypot -->
        <div class="hp-field" aria-hidden="true">
          <label>Company
            <input name="company" tabindex="-1" autocomplete="off" />
          </label>
        </div>

        <label>Full Name
          <input name="name" required placeholder="Your name" autocomplete="name" />
        </label>

        <label>Email
          <input type="email" name="email" required placeholder="your@email.com" autocomplete="email" />
        </label>

        <label>Phone / WhatsApp
          <input type="tel" name="phone" required placeholder="+94 ..." autocomplete="tel" />
        </label>

        <label>Subject
          <input name="subject" required placeholder="Booking / Inquiry" />
        </label>

        <label>Message
          <textarea name="message" rows="5" required minlength="5" placeholder="Your message..."></textarea>
        </label>

        <div class="actions">
          <button class="btn" id="contactSubmitBtn" type="submit">
            <i class="ri-send-plane-line" aria-hidden="true"></i> Send Message
          </button>
        </div>

        <p class="form-note muted">Tip: You can also email us directly or ping on WhatsApp.</p>
        <div id="formStatus" class="form-status" aria-live="polite"></div>
      </form>
    </div>

    <div class="map-panel">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247.65732203362722!2d79.9583407!3d6.7065573!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae24900754a525b%3A0x551a330dc3a0df35!2sShen%20Tattoo%20Studio!5e0!3m2!1sen!2slk!4v1767116206784!5m2!1sen!2slk"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>

      <div
        class="mini-pay"
        style="
          margin-top: 16px;
          padding: 18px;
          border-radius: 18px;
          border: 1px solid rgba(0,0,0,.08);
          background: rgba(255,255,255,.85);
          box-shadow: 0 14px 34px rgba(0,0,0,.08);
        "
      >
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
          <div>
            <h3 style="margin:0 0 6px;">Quick Payment</h3>
            <p class="muted" style="margin:0;">Pay your deposit/service online securely.</p>
          </div>

          <a href="payment.html" class="btn btn-whatsapp" style="white-space:nowrap;">
            <i class="ri-bank-card-line"></i> Go to Payment
          </a>
        </div>
      </div>
    </div>
  </div>

  <style>
    .hp-field{ position:absolute !important; left:-9999px !important; width:1px; height:1px; overflow:hidden; }
    .form-status{ margin-top:10px; font-size:14px; }
    .form-status.success{ color:#0a7a3d; }
    .form-status.error{ color:#b00020; }
    .btn[disabled]{ opacity:.6; cursor:not-allowed; }
  </style>


</section>

  
  <!-- FOOTER -->
<footer class="ft" id="footer">
  <div class="ft__top">
    <div class="container ft__grid">
      <div class="ft__brand">
        <a class="ft__logo" href="#top">
          <img class="ft__logoImg" src="assets/bgRemove_logo.png" alt="Shen Tattoo logo" />
          <div class="ft__logoText">
            <span class="ft__name">SHEN TATTOO</span>
            <span class="ft__tag">Tattoo & Piercing Studio</span>
          </div>
        </a>

        <p class="ft__desc">Premium tattoos, clean lines, and safe piercing crafted with care.</p>

        <!-- ✅ small extra line -->
        <p class="ft__note">Hygiene-first setup • Aftercare support available</p>

        <div class="ft__chips">
          <span class="ft__chip"><i class="ri-map-pin-2-line"></i> Panadura</span>
          <span class="ft__chip"><i class="ri-time-line"></i> Mon–Sun 10.30 am – 21:00 pm</span>
        </div>
      </div>

      <div class="ft__col">
        <h4 class="ft__title">Contact</h4>
        <a class="ft__link" href="tel:+94769969918"><i class="ri-phone-line"></i> +94 76 996 9918</a>
        <a class="ft__link" href="mailto:hello@shentattoo.com"><i class="ri-mail-line"></i> K.k.shehanperera@gmail.com</a>
        <a class="ft__link" href="https://maps.app.goo.gl/ZyAquughRhbvNuYKA" target="_blank" rel="noopener">
          <i class="ri-map-pin-line"></i> 03 Horana Rd, Panadura 12500
        </a>
      </div>

      <div class="ft__col">
        <h4 class="ft__title">Follow</h4>

        <div class="ft__social">
          <a class="ft__socialBtn" href="https://www.facebook.com/share/17uPGLVKVU/" aria-label="Facebook" target="_blank" rel="noopener">
            <i class="ri-facebook-circle-line"></i>
          </a>
          <a class="ft__socialBtn" href="https://www.instagram.com/shentattoostudio?igsh=a3Bhd3FqZnQ1bmNl" aria-label="Instagram" target="_blank" rel="noopener">
            <i class="ri-instagram-line"></i>
          </a>
          <a class="ft__socialBtn" href="https://www.tiktok.com/@shentattoostudio?_r=1&_t=ZS-92KL9e85QEn" aria-label="TikTok" target="_blank" rel="noopener">
            <i class="ri-tiktok-line"></i>
          </a>
          <a class="ft__socialBtn" href="https://wa.me/94769969918" aria-label="WhatsApp" target="_blank" rel="noopener">
            <i class="ri-whatsapp-line"></i>
          </a>
        </div>

        <div class="ft__cta">
          <p class="ft__ctaText">Ready for your next design?</p>
          <a class="ft__btn" href="booking.php" target="_blank" rel="noopener">
            <i class="ri-whatsapp-line"></i> Book Now
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="ft__bottom">
  <div class="container ft__bottomInner">

    <div class="ft__bottomRow">
      <p class="ft__copy">© <span id="year"></span> Shen Tattoo & Piercing. All rights reserved.</p>

      <p class="ft__credit">
        Crafted by
        <a href="https://auricodesolutions.com" target="_blank" rel="noopener">Auricode Solutions</a>
      </p>
    </div>

    <nav class="ft__legal" aria-label="Legal links">
      <a class="ft__legalLink" href="terms.php">Terms &amp; Conditions</a>
      <a class="ft__legalLink" href="refund.php">Return &amp; Refund Policy</a>
      <a class="ft__legalLink" href="privacy.php">Privacy Policy</a>
    </nav>

  </div>
</div>

</footer>

  <!-- Back to Top -->
  <a href="#top" class="to-top" id="toTopBtn" aria-label="Back to top">
    <i class="ri-arrow-up-line" aria-hidden="true"></i>
  </a>

  <!-- your main JS -->
  <script src="script.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // =============================
  // 0) After refresh -> go to #reviews (with header offset)
  // =============================
  (function(){
    const params = new URLSearchParams(location.search);
    if (params.get("review") === "sent" || location.hash === "#reviews") {
      const el = document.getElementById("reviews");
      if (!el) return;
      const offset = 90;
      setTimeout(() => {
        const y = el.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: y, behavior: "smooth" });
      }, 80);
    }
  })();

  // =============================
  // 1) Dialog open/close
  // =============================
  const dlg = document.getElementById("reviewDialog");
  const openBtn = document.getElementById("openReviewForm");
  const closeBtn = document.getElementById("closeReviewForm");
  const closeIcon = document.getElementById("closeReviewIcon");

  function openDialog(){
    if(!dlg) return;
    try { dlg.showModal(); }
    catch(e){ dlg.setAttribute("open","open"); }
  }

  function closeDialog(){
    if(!dlg) return;
    try { dlg.close(); }
    catch(e){ dlg.removeAttribute("open"); }
  }

  openBtn && openBtn.addEventListener("click", (e) => { e.preventDefault(); openDialog(); });
  closeBtn && closeBtn.addEventListener("click", (e) => { e.preventDefault(); closeDialog(); });
  closeIcon && closeIcon.addEventListener("click", (e) => { e.preventDefault(); closeDialog(); });

  if (dlg) {
    dlg.addEventListener("click", (e) => {
      if (e.target === dlg) closeDialog();
    });
  }

  // =============================
  // 2) Star input
  // =============================
  const starsInput = document.getElementById("starsInput");
  const ratingValue = document.getElementById("ratingValue");

  function setRating(val){
    if(!starsInput || !ratingValue) return;
    ratingValue.value = String(val);
    Array.from(starsInput.children).forEach((btn, idx) => {
      btn.classList.toggle("active", idx < val);
    });
  }

  if (starsInput && ratingValue) {
    starsInput.innerHTML = "";
    for (let i=1; i<=5; i++) {
      const b = document.createElement("button");
      b.type = "button";
      b.innerHTML = '<i class="ri-star-fill"></i>';
      b.dataset.value = String(i);
      b.setAttribute("aria-label", i + " star");
      starsInput.appendChild(b);
    }

    starsInput.addEventListener("click", (e) => {
      const b = e.target.closest("button");
      if(!b) return;
      setRating(Number(b.dataset.value || "5"));
    });

    setRating(5);
  }

  // =============================
  // 3) Image preview (upload)
  // =============================
  const form = document.getElementById("reviewForm");
  const preview = document.getElementById("reviewImgPreview");
  const fileInput = form ? form.querySelector('input[type="file"][name="image"]') : null;

  function clearPreview(){
    if(!preview || !fileInput) return;
    preview.src = "";
    preview.style.display = "none";
    fileInput.value = "";
  }

  if (fileInput && preview) {
    fileInput.addEventListener("change", () => {
      const f = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
      if(!f){ clearPreview(); return; }
      preview.src = URL.createObjectURL(f);
      preview.style.display = "block";
    });
  }

  // =============================
  // 4) Submit review (fetch) -> refresh to #reviews
  // =============================
  if (form) {
    const submitBtn = form.querySelector('button[type="submit"]');

    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      if(form.dataset.submitting === "1") return;
      form.dataset.submitting = "1";
      if(submitBtn) submitBtn.disabled = true;

      try{
        const fd = new FormData(form);
        const res = await fetch(form.action, { method:"POST", body: fd });
        const txt = (await res.text()).trim();

        if(res.ok && txt === "OK"){
          closeDialog();
          form.reset();
          setRating(5);
          clearPreview();

          window.location.href = "index.php?review";
          return;
        }

        alert("❌ Failed. Please try again.");
      }catch(err){
        alert("❌ Network error. Please try again.");
      }finally{
        form.dataset.submitting = "0";
        if(submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // =============================
  // 5) Load reviews from DB + render (ONLY ONE image)
  // =============================
  const grid = document.getElementById("reviewGrid");
  const loadMoreBtn = document.getElementById("loadMoreReviews");
  const filters = document.getElementById("ratingFilters");

  if(!grid) return;

  let all = [];
  let limit = 6;
  let currentFilter = "all";

  function escapeHtml(s){
    return String(s ?? "")
      .replace(/&/g,"&amp;")
      .replace(/</g,"&lt;")
      .replace(/>/g,"&gt;")
      .replace(/"/g,"&quot;")
      .replace(/'/g,"&#039;");
  }

  function normImg(p){
    p = String(p ?? "").trim();
    if(!p) return "";
    p = p.replace(/\\/g, "/");
    if (/^https?:\/\//i.test(p)) return p;
    if (p.startsWith("/")) return p;
    return "/" + p;
  }

  function stars(n){
    n = parseInt(n || 0, 10);
    let out = "";
    for (let i=1; i<=5; i++) {
      out += i <= n ? '<i class="ri-star-fill"></i>' : '<i class="ri-star-line"></i>';
    }
    return out;
  }

  function applyFilter(items){
    if(currentFilter === "all") return items;
    return items.filter(r => String(r.rating) === String(currentFilter));
  }

  function render(){
    const filtered = applyFilter(all);
    const show = filtered.slice(0, limit);

    grid.innerHTML = show.map(r => {
      const img = normImg(r.image_path);
      const name = escapeHtml(r.full_name);
      const text = escapeHtml(r.review_text);
      const rating = parseInt(r.rating || 0, 10);

      const raw = String(r.created_at || "").replace(" ", "T");
      const d = raw ? new Date(raw) : null;
      const niceDate = (d && !isNaN(d.getTime()))
        ? d.toLocaleDateString(undefined, { year:"numeric", month:"short", day:"2-digit" })
        : "";

      const photo = img ? `
        <a class="r-photo" href="${img}" rel="noopener">
          <img src="${img}" alt="Client review image" loading="lazy">
          <span class="zoom-badge" aria-hidden="true"><i class="ri-zoom-in-line"></i></span>
        </a>` : "";

      return `
        <article class="review-card" data-rating="${rating}">
          <div class="r-head">
            <div class="r-author">${name}</div>
            <div class="r-rating" aria-label="${rating} out of 5">${stars(rating)}</div>
          </div>

          <p class="r-text">${text}</p>

          ${photo}

          <div class="r-meta">${escapeHtml(niceDate)}</div>
        </article>
      `;
    }).join("");

    if(loadMoreBtn){
      loadMoreBtn.style.display = (limit < filtered.length) ? "" : "none";
    }
  }

  async function load(){
    try{
      const res = await fetch("api/reviews_list.php", { cache:"no-store" });
      const data = await res.json();
      all = Array.isArray(data.items) ? data.items : [];
      render();
    }catch(e){
      console.warn("Reviews load failed", e);
    }
  }

  loadMoreBtn && loadMoreBtn.addEventListener("click", () => {
    limit += 6;
    render();
  });

  filters && filters.addEventListener("click", (e) => {
    const btn = e.target.closest(".chip");
    if(!btn) return;

    filters.querySelectorAll(".chip").forEach(c => c.classList.remove("active"));
    btn.classList.add("active");

    currentFilter = btn.dataset.filter || "all";
    limit = 6;
    render();
  });

  load();

  // =============================
  // ✅ 6) Image zoom modal (Lightbox)
  // =============================
  const imgModal = document.getElementById("imgModal");
  const imgModalImg = document.getElementById("imgModalImg");
  const imgModalClose = document.getElementById("imgModalClose");

  function openImgModal(src){
    if(!imgModal || !imgModalImg) return;
    imgModalImg.src = src;
    imgModal.classList.add("open");
    imgModal.setAttribute("aria-hidden","false");
    document.body.style.overflow = "hidden";
  }

  function closeImgModal(){
    if(!imgModal || !imgModalImg) return;
    imgModal.classList.remove("open");
    imgModal.setAttribute("aria-hidden","true");
    imgModalImg.src = "";
    document.body.style.overflow = "";
  }

  // click thumbnail (works for BOTH PHP + JS rendered)
  document.addEventListener("click", (e) => {
    const a = e.target.closest("a.r-photo");
    if(!a) return;
    e.preventDefault();
    const src = a.getAttribute("href") || a.querySelector("img")?.getAttribute("src");
    if(src) openImgModal(src);
  });

  imgModalClose && imgModalClose.addEventListener("click", closeImgModal);

  // click outside to close
  imgModal && imgModal.addEventListener("click", (e) => {
    if(e.target === imgModal) closeImgModal();
  });

  // ESC to close
  document.addEventListener("keydown", (e) => {
    if(e.key === "Escape" && imgModal && imgModal.classList.contains("open")) closeImgModal();
  });

});
</script>
  
  <!-- EmailJS (ONLY ONCE) -->
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const form = document.getElementById("contactForm");
      const statusEl = document.getElementById("formStatus");
      const btn = document.getElementById("contactSubmitBtn");

      const PUBLIC_KEY  = "aWO4h0UDwozmXBTk4";
      const SERVICE_ID  = "service_x8a56gw";
      const TEMPLATE_ID = "template_3l31mbk";

      if (!form || !statusEl) return;

      emailjs.init({ publicKey: PUBLIC_KEY });

      const nowTime = () => new Date().toLocaleString("en-LK", {
        year:"numeric", month:"short", day:"2-digit", hour:"2-digit", minute:"2-digit"
      });

      const setStatus = (type, msg) => {
        statusEl.textContent = msg;
        statusEl.className = "form-status " + (type || "");
      };

      form.addEventListener("submit", async (e) => {
        e.preventDefault();

        // honeypot
        const hp = form.querySelector('input[name="company"]');
        if (hp && hp.value.trim() !== "") {
          setStatus("success", "✅ Sent!");
          form.reset();
          return;
        }

        const name    = form.querySelector('[name="name"]')?.value.trim();
        const email   = form.querySelector('[name="email"]')?.value.trim();
        const phone   = form.querySelector('[name="phone"]')?.value.trim();
        const subject = form.querySelector('[name="subject"]')?.value.trim();
        const message = form.querySelector('[name="message"]')?.value.trim();

        if (!name || !email || !phone || !subject || !message) {
          setStatus("error", "Please fill all fields (including phone).");
          return;
        }

        btn && (btn.disabled = true);
        setStatus("", "Sending...");

        try {
          // ✅ send explicit params
          await emailjs.send(SERVICE_ID, TEMPLATE_ID, {
            name,
            email,
            phone,
            subject,
            message,
            time: nowTime(),
          });

          setStatus("success", "✅ Message sent!");
          form.reset();
        } catch (err) {
          console.log("FAILED:", err);
          setStatus("error", "❌ " + (err?.text || "Failed to send. Please try again."));
        } finally {
          btn && (btn.disabled = false);
        }
      });
    });
  </script>



  







</body>
</html>
