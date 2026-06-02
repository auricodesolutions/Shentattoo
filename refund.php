<?php
// refund.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Return & Refund Policy | Shen Tattoo</title>
  <meta name="description" content="Return and refund policy for Shen Tattoo & Piercing Studio." />

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{--bg:#070A10;--card:rgba(255,255,255,.06);--line:rgba(255,255,255,.10);--text:rgba(255,255,255,.92);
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
    <h1>Return &amp; Refund Policy</h1>
    <p>
      We keep this policy simple and fair. Please read before making a payment or confirming an appointment.
    </p>
  </section>

  <section class="card">
    <div class="card__inner">

      <h2>1) Deposits</h2>
      <ul>
        <li>If a deposit is required, it reserves your time slot.</li>
        <li>Deposits are usually <strong>non-refundable</strong> because the slot is held for you.</li>
        <li>If we cancel your appointment, any deposit paid will be refunded or moved to a new date (your choice).</li>
      </ul>

      <h2>2) Service Payments</h2>
      <ul>
        <li>Once the tattoo/piercing service is completed, payments are not refundable.</li>
        <li>If you have a concern, contact us within a reasonable time so we can review and support you.</li>
      </ul>

      <h2>3) Rescheduling</h2>
      <ul>
        <li>Please notify us early if you need to change your date/time.</li>
        <li>Late cancellations or repeated reschedules may result in deposit loss (slot was reserved).</li>
      </ul>

      <h2>4) No-Shows</h2>
      <ul>
        <li>Missed appointments without notice are treated as no-shows.</li>
        <li>In no-show cases, the deposit (if paid) is not refunded.</li>
      </ul>

      <h2>5) Products (if you sell aftercare items)</h2>
      <ul>
        <li>Unopened, unused products may be eligible for exchange/return within a short period (if applicable).</li>
        <li>Opened/used products are not returnable for hygiene reasons.</li>
      </ul>

      <div class="note">
        <strong>Need help?</strong> Contact us on WhatsApp (+94 76 996 9918) or email (K.k.shehanperera@gmail.com).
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
      <a href="privacy.php">Privacy Policy</a>
    </nav>
  </div>
</footer>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
</body>
</html>
