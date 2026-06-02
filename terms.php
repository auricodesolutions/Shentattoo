<?php
// terms.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Terms & Conditions | Shen Tattoo</title>
  <meta name="description" content="Terms and conditions for Shen Tattoo & Piercing Studio." />

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg:#070A10;
      --card:rgba(255,255,255,.06);
      --card2:rgba(255,255,255,.08);
      --line:rgba(255,255,255,.10);
      --text:rgba(255,255,255,.92);
      --muted:rgba(255,255,255,.70);
      --muted2:rgba(255,255,255,.55);
      --accent:#F2D04F;
      --radius:18px;
      --shadow: 0 18px 60px rgba(0,0,0,.45);
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: radial-gradient(900px 420px at 20% 10%, rgba(242,208,79,.10), transparent 60%),
                  radial-gradient(700px 380px at 80% 0%, rgba(255,255,255,.06), transparent 55%),
                  var(--bg);
      color:var(--text);
    }
    a{color:inherit}
    .container{max-width:1100px;margin:0 auto;padding:0 18px}

    /* Top bar */
    .top{
      position:sticky; top:0; z-index:10;
      background: rgba(7,10,16,.72);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--line);
    }
    .top__row{
      display:flex; align-items:center; justify-content:space-between;
      padding:14px 0; gap:14px;
    }
    .brand{
      display:flex; align-items:center; gap:12px; text-decoration:none;
    }
    .brand img{width:44px;height:44px;object-fit:contain}
    .brand strong{display:block; font-size:1rem; letter-spacing:.06em}
    .brand span{display:block; font-size:.88rem; color:var(--muted)}
    .nav{
      display:flex; gap:10px; align-items:center; flex-wrap:wrap;
    }
    .nav a{
      text-decoration:none;
      font-size:.92rem;
      color:var(--muted);
      padding:10px 12px;
      border:1px solid transparent;
      border-radius:999px;
    }
    .nav a:hover{color:var(--text); border-color: var(--line); background: rgba(255,255,255,.04)}
    .nav .btn{
      color:#111;
      background: var(--accent);
      border-color: transparent;
      font-weight:700;
    }
    .nav .btn:hover{filter:brightness(1.02)}

    /* Page */
    .hero{
      padding:34px 0 10px;
    }
    .hero h1{
      margin:0;
      font-size:2.1rem;
      letter-spacing:.02em;
    }
    .hero p{
      margin:10px 0 0;
      color:var(--muted);
      max-width:70ch;
      line-height:1.6;
    }
    .card{
      margin:18px 0 28px;
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.04));
      border:1px solid var(--line);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow:hidden;
    }
    .card__inner{padding:22px}
    .meta{
      display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;
      color:var(--muted2); font-size:.92rem;
    }
    .pill{
      border:1px solid var(--line);
      background: rgba(0,0,0,.15);
      padding:8px 12px;
      border-radius:999px;
    }
    h2{
      margin:22px 0 10px;
      font-size:1.2rem;
      letter-spacing:.02em;
    }
    ul{margin:10px 0 0; padding-left:18px; color:var(--muted); line-height:1.7}
    p{color:var(--muted); line-height:1.7; margin:10px 0 0}
    .note{
      margin-top:16px;
      padding:14px 14px;
      border:1px dashed rgba(242,208,79,.35);
      background: rgba(242,208,79,.08);
      border-radius: 14px;
      color: rgba(255,255,255,.84);
    }

    /* Footer */
    .footer{
      border-top:1px solid var(--line);
      padding:18px 0 22px;
      color:var(--muted2);
    }
    .footer__row{
      display:flex; justify-content:space-between; gap:14px; flex-wrap:wrap;
      font-size:.95rem;
      align-items:center;
    }
    .legal{
      display:flex; gap:10px; flex-wrap:wrap; justify-content:center;
      margin-top:10px;
    }
    .legal a{
      text-decoration:none;
      opacity:.8;
    }
    .legal a:hover{opacity:1; text-decoration:underline; text-underline-offset:4px}
    .legal a + a::before{
      content:"•";
      margin:0 10px 0 2px;
      opacity:.35;
      text-decoration:none;
    }

    @media (max-width:700px){
      .hero h1{font-size:1.7rem}
      .footer__row{flex-direction:column; text-align:center}
    }
  </style>
</head>

<body>
  <header class="top">
    <div class="container top__row">
      <a class="brand" href="index.php">
        <img src="assets/bgRemove_logo.png" alt="Shen Tattoo logo">
        <div>
          <strong>SHEN TATTOO</strong>
          <span>Tattoo & Piercing Studio</span>
        </div>
      </a>

      <nav class="nav" aria-label="Page navigation">
        <a href="index.php">Home</a>
        <a href="booking.php" class="btn">Book Appointment</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="hero">
      <h1>Terms &amp; Conditions</h1>
      <p>
        These terms help keep every appointment safe, smooth, and professional. By booking or using our services, you agree to the terms below.
      </p>
      <div class="meta">
        <span class="pill">Studio: Shen Tattoo & Piercing</span>
        <span class="pill">Location: Panadura</span>
        <span class="pill">Last updated: <span id="updatedDate">2026-01-01</span></span>
      </div>
    </section>

    <section class="card">
      <div class="card__inner">

        <h2>1) Appointments &amp; Bookings</h2>
        <ul>
          <li>Appointments are confirmed after we agree on date/time and required details.</li>
          <li>Please arrive on time. Late arrivals may reduce session time or require rescheduling.</li>
          <li>No-shows may lose the booking deposit (if applicable).</li>
        </ul>

        <h2>2) Age &amp; Consent</h2>
        <ul>
          <li>We follow age and consent requirements for tattoos and piercings.</li>
          <li>Valid ID may be requested before service.</li>
        </ul>

        <h2>3) Deposits &amp; Payments</h2>
        <ul>
          <li>Some bookings may require a deposit to reserve your slot.</li>
          <li>Deposits are usually non-refundable and go toward your final total (unless stated otherwise).</li>
          <li>Final payment is due on the day of the appointment.</li>
        </ul>

        <h2>4) Reschedule &amp; Cancellations</h2>
        <ul>
          <li>If you need to reschedule, please notify us early as possible.</li>
          <li>Late cancellations may forfeit the deposit because the time slot is reserved for you.</li>
        </ul>

        <h2>5) Health &amp; Safety</h2>
        <ul>
          <li>Please disclose any health conditions, allergies, medications, or skin issues before the session.</li>
          <li>We may refuse service if it is unsafe or if proper information is not provided.</li>
          <li>Aftercare instructions must be followed for best healing results.</li>
        </ul>

        <h2>6) Aftercare &amp; Results</h2>
        <ul>
          <li>Healing varies by person and skin type.</li>
          <li>We are not responsible for healing issues caused by poor aftercare or external factors.</li>
        </ul>

        <h2>7) Artwork &amp; Design Use</h2>
        <ul>
          <li>Custom designs created by the studio remain our intellectual property unless agreed otherwise.</li>
          <li>We may photograph finished work for portfolio/social media (we can respect privacy requests if you tell us).</li>
        </ul>

        <h2>8) Changes to Terms</h2>
        <p>
          We may update these terms occasionally. The latest version will be available on this page.
        </p>

        <div class="note">
          <strong>Need help?</strong> Contact us via WhatsApp or email for booking and policy questions.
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
