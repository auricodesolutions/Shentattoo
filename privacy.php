<?php
// privacy.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Privacy Policy | Shen Tattoo</title>
  <meta name="description" content="Privacy policy for Shen Tattoo & Piercing Studio." />

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{--bg:#070A10;--line:rgba(255,255,255,.10);--text:rgba(255,255,255,.92);
      --muted:rgba(255,255,255,.70);--muted2:rgba(255,255,255,.55);--accent:#F2D04F;--r:18px;--sh:0 18px 60px rgba(0,0,0,.45);}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
      background: radial-gradient(900px 420px at 20% 10%, rgba(242,208,79,.10), transparent 60%), var(--bg); color:var(--text);}
    .container{max-width:1100px;margin:0 auto;padding:0 18px}
    a{color:inherit}

    .top{position:sticky;top:0;z-index:10;background:rgba(7,10,16,.72);backdrop-filter:blur(14px);border-bottom:1px solid var(--line);}
    .top__row{display:flex;align-items:center;justify-content:space-between;padding:14px 0;gap:14px}
    .brand{display:flex;align-items:center;gap:12px;text-decoration:none}
    .brand img{width:44px;height:44px;object-fit:contain}
    .brand strong{display:block;font-size:1rem;letter-spacing:.06em}
    .brand span{display:block;font-size:.88rem;color:var(--muted)}
    .nav{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
    .nav a{text-decoration:none;font-size:.92rem;color:var(--muted);padding:10px 12px;border:1px solid transparent;border-radius:999px}
    .nav a:hover{color:var(--text);border-color:var(--line);background:rgba(255,255,255,.04)}
    .nav .btn{color:#111;background:var(--accent);font-weight:700}

    .hero{padding:34px 0 10px}
    h1{margin:0;font-size:2.1rem}
    p{color:var(--muted);line-height:1.7;margin:10px 0 0}
    .card{margin:18px 0 28px;background:linear-gradient(180deg,rgba(255,255,255,.07),rgba(255,255,255,.04));
      border:1px solid var(--line);border-radius:var(--r);box-shadow:var(--sh);overflow:hidden}
    .card__inner{padding:22px}
    h2{margin:22px 0 10px;font-size:1.2rem}
    ul{margin:10px 0 0;padding-left:18px;color:var(--muted);line-height:1.7}
    .note{margin-top:16px;padding:14px;border:1px dashed rgba(242,208,79,.35);background:rgba(242,208,79,.08);border-radius:14px}

    .footer{border-top:1px solid var(--line);padding:18px 0 22px;color:var(--muted2)}
    .footer__row{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;font-size:.95rem;align-items:center}
    .legal{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-top:10px}
    .legal a{text-decoration:none;opacity:.8}
    .legal a:hover{opacity:1;text-decoration:underline;text-underline-offset:4px}
    .legal a + a::before{content:"•";margin:0 10px 0 2px;opacity:.35}

    @media (max-width:700px){h1{font-size:1.7rem}.footer__row{flex-direction:column;text-align:center}}
  </style>
</head>

<body>
<header class="top">
  <div class="container top__row">
    <a class="brand" href="index.php">
      <img src="assets/bgRemove_logo.png" alt="Shen Tattoo logo">
      <div><strong>SHEN TATTOO</strong><span>Tattoo & Piercing Studio</span></div>
    </a>
    <nav class="nav" aria-label="Navigation">
      <a href="index.php">Home</a>
      <a href="booking.php" class="btn">Book Appointment</a>
    </nav>
  </div>
</header>

<main class="container">
  <section class="hero">
    <h1>Privacy Policy</h1>
    <p>
      We respect your privacy. This page explains what information we collect and how we use it.
    </p>
  </section>

  <section class="card">
    <div class="card__inner">

      <h2>1) Information We Collect</h2>
      <ul>
        <li>Contact details (name, phone, email) when you message or book.</li>
        <li>Appointment details (preferred date/time, service type, notes you provide).</li>
        <li>Basic technical data (device/browser info) for site security and performance.</li>
      </ul>

      <h2>2) How We Use Your Information</h2>
      <ul>
        <li>To confirm bookings and communicate with you.</li>
        <li>To provide customer support and aftercare guidance.</li>
        <li>To improve our services and website experience.</li>
      </ul>

      <h2>3) Sharing Your Data</h2>
      <ul>
        <li>We do not sell your personal information.</li>
        <li>We may use trusted services (e.g., email, hosting, maps, payment services) to run our website and bookings.</li>
        <li>We only share what is necessary to provide the service.</li>
      </ul>

      <h2>4) Cookies</h2>
      <ul>
        <li>Cookies may be used for basic site functions and analytics (if enabled).</li>
        <li>You can control cookies from your browser settings.</li>
      </ul>

      <h2>5) Photos &amp; Portfolio</h2>
      <ul>
        <li>We may photograph completed work for portfolio/social media.</li>
        <li>If you want privacy, tell us before or after your session and we will respect it.</li>
      </ul>

      <h2>6) Data Security</h2>
      <p>
        We take reasonable steps to protect your data. However, no online system is 100% secure.
      </p>

      <h2>7) Contact</h2>
      <p>
        For privacy questions, contact us at <strong>K.k.shehanperera@gmail.com</strong> or WhatsApp <strong>+94 76 996 9918</strong>.
      </p>

      <div class="note">
        <strong>Updates:</strong> We may update this policy from time to time. The latest version will always be available on this page.
      </div>

    </div>
  </section>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer__row">
      <div>© <span id="year"></span> Shen Tattoo & Piercing. All rights reserved.</div>
      <div>Crafted by <a href="https://auricodesolutions.com" target="_blank" rel="noopener">Auricode Solutions</a></div>
    </div>

    <nav class="legal" aria-label="Legal">
      <a href="terms.php">Terms &amp; Conditions</a>
      <a href="refund.php">Return &amp; Refund Policy</a>
      <a href="privacy.php">Privacy Polic
