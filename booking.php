<?php
require_once __DIR__ . "/config/db.php";

function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }

$success = (($_GET["success"] ?? "") === "1");
$error   = $_GET["error"] ?? "";

$errorMsg = "";
if ($error === "1")     $errorMsg = "Please fill all required fields.";
if ($error === "email") $errorMsg = "Please enter a valid email address.";
if ($error === "age")   $errorMsg = "Age confirmation is required.";
if ($error === "db")    $errorMsg = "Database error. Please try again.";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Book Your Session — Shen Tattoo & Piercing</title>
  <meta name="description" content="Book a tattoo or body piercing session. Tell us your idea, placement, size, and preferred date.">

  <meta name="robots" content="index,follow" />
  <link rel="canonical" href="https://shentattoo.com/booking.php" />

  <meta property="og:type" content="website" />
  <meta property="og:title" content="Book Your Session — Shen Tattoo & Piercing" />
  <meta property="og:description" content="Book a tattoo or body piercing session. Tell us your idea, placement, size, and preferred date." />
  <meta property="og:url" content="https://shentattoo.com/booking.php" />
  <meta property="og:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />
  <meta property="og:site_name" content="Shen Tattoo & Piercing" />
  <meta property="og:locale" content="en_LK" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Book Your Session — Shen Tattoo & Piercing" />
  <meta name="twitter:description" content="Book a tattoo or body piercing session." />
  <meta name="twitter:image" content="https://shentattoo.com/assets/seo/og-image.jpg" />

  <!-- Favicons -->
  <link rel="icon" href="/favicon.ico" sizes="any" />
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <meta name="theme-color" content="#0b0b0f" />

  <!-- Google Fonts (optional, matches your brand) -->
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- RemixIcon (because your topbar uses ri-*) -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

  <link rel="stylesheet" href="styles.css">

  <style>
    :root{
      --brand-teal: #e6cb30;
      --brand-dark: #0f0f10;
    }
    body{ font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; }

    /* Navbar */
    .navbar-brand .logo-mark{
      display:inline-block; background:var(--brand-teal); color:#001814;
      font-weight:900; border-radius:.5rem; padding:.25rem .45rem; margin-right:.4rem;
    }
    .navbar{ box-shadow: 0 4px 24px rgba(0,0,0,.06); }

    /* Hero */
    .hero{
      background: linear-gradient(180deg, #0f0f10, #1b1b1c);
      color:#fff;
      padding: 64px 0 40px;
      position:relative;
      overflow:hidden;
    }
    .hero h1{
      font-family: "Bebas Neue", Impact, Haettenschweiler, "Arial Narrow Bold", sans-serif;
      letter-spacing:.5px;
      font-size: clamp(42px, 8vw, 110px);
      line-height:.9;
      margin: .2rem 0 .4rem;
      text-transform: uppercase;
    }
    .hero p.lead{ color:#c9c9c9; max-width: 720px; }

    /* Page layout */
    .page-wrap{ padding: 48px 0 64px; }
    .sticky-aside{ position: sticky; top: 88px; }

    /* Cards */
    .card{ border:1px solid #e5e7eb; box-shadow: 0 10px 30px rgba(2,6,23,.06); }
    .card img{ border-radius:.6rem; }

    /* Buttons */
    .btn-teal{
      --bs-btn-color:#001814;
      --bs-btn-bg: var(--brand-teal);
      --bs-btn-border-color: var(--brand-teal);
      --bs-btn-hover-bg: color-mix(in srgb, var(--brand-teal) 90%, #000 10%);
      --bs-btn-hover-border-color: var(--brand-teal);
      --bs-btn-focus-shadow-rgb: 48,230,207;
      --bs-btn-active-bg: color-mix(in srgb, var(--brand-teal) 85%, #000 15%);
      --bs-btn-active-border-color: var(--brand-teal);
      font-weight:800;
      border-width:2px;
      border-radius: 999px;
    }
    .btn-outline-dark.round{ border-radius:999px; border-width:2px; }

    /* Inputs */
    .form-control:focus, .form-select:focus{
      border-color: var(--brand-teal);
      box-shadow: 0 0 0 .25rem color-mix(in srgb, var(--brand-teal) 25%, transparent);
    }

    /* Section headings in cards */
    .section-title{
      font-family: "Bebas Neue", Impact, Haettenschweiler, "Arial Narrow Bold", sans-serif;
      text-transform: uppercase;
      letter-spacing:.5px;
    }

    /* Footer */
    footer{ border-top:1px solid #e5e7eb; color:#6b7280; padding: 24px 0; }
  </style>
</head>
<body>

  <!-- Top Bar (Modern) -->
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
        </div>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <header class="hero" id="top">
    <div class="container">
      <h1>Book Your Session</h1>
      <p class="lead mb-0">Tell us your idea, placement, size, preferred date & time. We’ll reply within 24 hours.</p>
    </div>
  </header>

  <!-- PAGE CONTENT -->
  <main id="book" class="page-wrap">
    <div class="container">

      <?php if($success): ?>
        <div class="alert alert-success fw-bold">✅ Booking submitted! Waiting for admin approval.</div>
      <?php elseif($errorMsg): ?>
        <div class="alert alert-danger fw-bold"><?= h($errorMsg) ?></div>
      <?php endif; ?>

      <div class="row g-4">
        <!-- Left: Form -->
        <div class="col-lg-8">
          <div class="card border-0">
            <div class="card-body p-4 p-md-5">
              <h2 class="section-title mb-4">Booking Details</h2>

              <form id="bookingForm"
                    class="row g-3 needs-validation"
                    method="post"
                    action="api/booking_submit.php"
                    enctype="multipart/form-data"
                    novalidate>

                <!-- Name / Phone -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Full Name</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="name"  required>
                    <div class="invalid-feedback">Please enter your name.</div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Phone / WhatsApp</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" class="form-control" name="phone" placeholder="+94 ..." pattern="^[+0-9][0-9\s-]{6,}$" required>
                    <div class="invalid-feedback">Enter a valid phone number.</div>
                  </div>
                </div>

                <!-- Email / Service -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Email</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-at"></i></span>
                    <input type="email" class="form-control" name="email" placeholder="your@email.com" required>
                    <div class="invalid-feedback">Enter a valid email.</div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Service</label>
                  <select class="form-select" name="service" required>
                    <option value="">Choose…</option>
                    <option value="Tattoo">Tattoo</option>
                    <option value="Piercing">Piercing</option>
                    <option value="Tattoo & Piercing">Tattoo & Piercing</option>
                  </select>
                  <div class="invalid-feedback">Please choose a service.</div>
                </div>

                <!-- Date / Time -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Preferred Date</label>
                  <input type="date" class="form-control" name="date" required>
                  <div class="invalid-feedback">Pick a valid date.</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Time Slot</label>
                  <select class="form-select" name="time" required>
                    <option value="">Choose…</option>
                    <option>10:00–11:00</option>
                    <option>11:00–12:00</option>
                    <option>13:00–14:00</option>
                    <option>14:00–15:00</option>
                    <option>16:00–17:00</option>
                    <option>17:00–18:00</option>
                  </select>
                  <div class="invalid-feedback">Select a time slot.</div>
                </div>

                <!-- Placement / Size -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Placement</label>
                  <input type="text" class="form-control" name="placement" placeholder="e.g., forearm, upper back, helix, nose">
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Approx. Size</label>
                  <input type="text" class="form-control" name="size" placeholder="e.g., 10 cm, palm size">
                </div>

                <!-- Artist -->
                <div class="col-12">
                  <label class="form-label fw-semibold">Preferred Artist (optional)</label>
                  <input type="text" class="form-control" name="artist" placeholder="e.g., Shen / Any">
                </div>

                <!-- Notes -->
                <div class="col-12">
                  <label class="form-label fw-semibold">Idea / Notes</label>
                  <textarea class="form-control" name="notes" rows="5" placeholder="Tell us the story you want to ink or your piercing choice…"></textarea>
                </div>

                <!-- Files -->
                <div class="col-12">
                  <label class="form-label fw-semibold">Reference Images (optional)</label>
                  <input class="form-control" type="file" name="refs[]" accept="image/*" multiple>
                  <div class="form-text">You can attach multiple images.</div>
                </div>

                <!-- Policies -->
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="policy" name="age_confirmed" value="1" required>
                    <label class="form-check-label" for="policy">
                      I’m over 18 or accompanied by a guardian. I agree to studio policies.
                    </label>
                    <div class="invalid-feedback">Please confirm to continue.</div>
                  </div>
                </div>

                <!-- Actions -->
                <div class="col-12 d-flex flex-wrap gap-2">
                  <button class="btn btn-teal btn-lg px-4" type="submit">
                    <i class="bi bi-send"></i> Send Request
                  </button>
                  <a id="waBtn" class="btn btn-outline-dark round btn-lg px-4" href="#" target="_blank" rel="noopener">
                    <i class="bi bi-whatsapp"></i> Send via WhatsApp
                  </a>
                </div>

                <!-- Alert (same text, now shows only when success=1) -->
                <div id="success" class="alert alert-info mt-3 mb-0 fw-bold <?= $success ? '' : 'd-none' ?>" role="alert">
                  Thanks! We received your details — we’ll get back to you soon.
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Right: Aside -->
        <div class="col-lg-4">
          <div class="card border-0 sticky-aside">
            <img src="assets/about/Shop.jpeg" class="card-img-top" alt="Studio">
            <div class="card-body">
              <h5 class="card-title fw-bold mb-2">What to Expect</h5>
              <ul class="list-unstyled mb-3">
                <li class="mb-1"><i class="bi bi-check2-circle text-success me-2"></i>Free 10–15 min consultation</li>
                <li class="mb-1"><i class="bi bi-check2-circle text-success me-2"></i>Design preview & sizing on skin</li>
                <li class="mb-1"><i class="bi bi-check2-circle text-success me-2"></i>Sterile, single-use needles</li>
                <li class="mb-1"><i class="bi bi-check2-circle text-success me-2"></i>Detailed aftercare guide</li>
              </ul>
              <div class="d-grid">
                <a href="index.php#gallery" class="btn btn-outline-dark round">
                  <i class="bi bi-images"></i> See our work
                </a>
              </div>
            </div>
          </div>
        </div><!-- /col -->
      </div><!-- /row -->
    </div><!-- /container -->
  </main>

  <!-- FOOTER -->
  <footer>
    <div class="container text-center">
      © <span id="year"></span> Shen Tattoo & Piercing. All rights reserved.
    </div>
  </footer>

  <!-- Bootstrap JS + (optional) your site JS if it handles the mobile menu -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>

  <script>
    // Year
    document.getElementById('year').textContent = new Date().getFullYear();

    // ✅ prevent past dates
    (function(){
      const form = document.getElementById('bookingForm');
      if(!form) return;
      const dateInput = form.querySelector('input[type="date"]');
      if(!dateInput) return;

      const today = new Date();
      today.setHours(0,0,0,0);
      dateInput.min = today.toISOString().slice(0,10);
    })();

    // ✅ Required fields highlight on submit (Bootstrap validation)
    (function(){
      const form = document.getElementById('bookingForm');
      if (!form) return;

      form.addEventListener('submit', function(e){
        form.classList.add('was-validated');
        if (!form.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
          form.querySelector(':invalid')?.focus();
        }
      }, false);
    })();

    // ✅ WhatsApp prefill (same behavior, includes age_confirmed too)
    (function(){
      const form = document.getElementById('bookingForm');
      const waBtn = document.getElementById('waBtn');
      const WHATSAPP_NUMBER = '94769969918';

      if (!form || !waBtn) return;

      function buildMessage(d){
        return [
          'New Booking Request',
          '-------------------------',
          'Name: ' + (d.name||''),
          'Phone: ' + (d.phone||''),
          'Email: ' + (d.email||''),
          'Service: ' + (d.service||''),
          'Preferred Date: ' + (d.date||''),
          'Time: ' + (d.time||''),
          'Placement: ' + (d.placement||''),
          'Approx Size: ' + (d.size||''),
          'Artist: ' + (d.artist||''),
          'Notes: ' + (d.notes||'')
        ].join('\n');
      }

      function updateWA(){
        const fd = new FormData(form);
        const d = Object.fromEntries(fd.entries());
        const msg = encodeURIComponent(buildMessage(d));
        waBtn.href = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + msg;
      }

      form.addEventListener('input', updateWA);
      updateWA();
    })();
  </script>
</body>
</html>
