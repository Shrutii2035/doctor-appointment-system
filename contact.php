<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare Hospital — Contact & Details</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --teal-900: #1a4a40;
      --teal-800: #2e6e60;
      --teal-700: #3a8a78;
      --teal-600: #4aa090;
      --mint:     #aef1e0;
      --mint-dim: #7dd4bf;
      --cream:    #e8fdf9;
      --glass:    rgba(44, 110, 96, 0.55);
      --glass-dark: rgba(20, 60, 50, 0.80);
      --border:   rgba(174, 241, 224, 0.18);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      background: var(--teal-900);
      color: var(--cream);
      overflow-x: hidden;
    }

    /* ── Background ── */
    .bg {
      position: fixed; inset: 0; z-index: 0;
      background-image: url("img2.avif");
      background-size: cover;
      background-position: center;
      filter: blur(5px) brightness(0.5) saturate(1.2);
    }
    .bg-overlay {
      position: fixed; inset: 0; z-index: 1;
      background: linear-gradient(160deg, rgba(15,50,42,0.65) 0%, rgba(8,30,25,0.75) 100%);
    }

    /* ── Topbar ── */
    .topbar {
      position: sticky; top: 0; z-index: 20;
      display: flex; align-items: center; justify-content: space-between;
      padding: 14px 40px;
      background: var(--glass-dark);
      border-bottom: 1px solid var(--border);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .brand {
      display: flex; align-items: center; gap: 10px;
      text-decoration: none;
    }
    .brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--teal-600), var(--mint));
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
    }
    .brand-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 22px; font-weight: 700;
      color: var(--cream); letter-spacing: 0.4px;
    }
    .brand-name span { color: var(--mint); }

    .nav {
      display: flex; align-items: center; gap: 6px;
    }
    .nav a {
      padding: 8px 18px; border-radius: 8px;
      text-decoration: none; font-size: 14px; font-weight: 500;
      color: var(--mint-dim); transition: all 0.2s;
    }
    .nav a:hover { background: var(--glass); color: var(--cream); }
    .nav a.btn {
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream);
      box-shadow: 0 2px 10px rgba(0,0,0,0.25);
    }
    .nav a.btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.35); }

    /* ── Page ── */
    .page {
      position: relative; z-index: 2;
      min-height: 100vh;
      display: flex; flex-direction: column;
    }

    /* ── Hero strip ── */
    .hero {
      text-align: center;
      padding: 52px 24px 36px;
      animation: fadeUp 0.5s ease both;
    }
    .hero .eyebrow {
      display: inline-block;
      font-size: 11px; font-weight: 500; letter-spacing: 3px;
      text-transform: uppercase; color: var(--mint);
      margin-bottom: 12px;
      padding: 4px 14px;
      border: 1px solid rgba(174,241,224,0.25);
      border-radius: 20px;
      background: rgba(174,241,224,0.07);
    }
    .hero h1 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 58px; font-weight: 700;
      color: var(--cream); line-height: 1.05;
    }
    .hero h1 span { color: var(--mint); }
    .hero p {
      margin-top: 12px;
      color: var(--mint-dim); font-size: 15px; font-weight: 300;
    }

    /* ── Divider line ── */
    .divider {
      width: 60px; height: 2px;
      background: linear-gradient(90deg, var(--teal-600), var(--mint));
      margin: 18px auto 0;
      border-radius: 2px;
    }

    /* ── Info grid ── */
    .grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
      max-width: 860px;
      margin: 0 auto;
      padding: 0 24px 24px;
      animation: fadeUp 0.5s 0.1s ease both;
    }

    .info-card {
      background: var(--glass);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 26px 28px;
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      display: flex; align-items: flex-start; gap: 16px;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .info-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .card-icon {
      width: 46px; height: 46px; flex-shrink: 0;
      background: rgba(174,241,224,0.1);
      border: 1px solid rgba(174,241,224,0.2);
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
    }
    .card-body { flex: 1; min-width: 0; }
    .card-label {
      font-size: 10px; font-weight: 500; letter-spacing: 2px;
      text-transform: uppercase; color: var(--mint-dim);
      margin-bottom: 6px;
    }
    .card-value {
      font-size: 16px; font-weight: 400; color: var(--cream);
      line-height: 1.4; word-break: break-word;
    }
    .card-value a {
      color: var(--mint); text-decoration: none;
    }
    .card-value a:hover { text-decoration: underline; }

    /* ── Full-width social card ── */
    .social-card {
      grid-column: 1 / -1;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 14px;
      padding: 24px;
    }
    .social-card .card-label { text-align: center; }
    .social-img {
      max-height: 70px;
      border-radius: 8px;
      opacity: 0.9;
      transition: opacity 0.2s;
    }
    .social-img:hover { opacity: 1; }

    /* ── Footer ── */
    .footer {
      text-align: center;
      padding: 20px 24px 36px;
      font-size: 12px; color: rgba(174,241,224,0.35);
      animation: fadeUp 0.5s 0.2s ease both;
    }

    /* ── Animation ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Mobile ── */
    @media (max-width: 600px) {
      .topbar { padding: 12px 16px; }
      .nav a:not(.btn) { display: none; }
      .hero { padding: 36px 16px 24px; }
      .hero h1 { font-size: 36px; }
      .grid { grid-template-columns: 1fr; padding: 0 16px 20px; gap: 12px; }
      .info-card { padding: 20px 18px; }
      .card-value { font-size: 15px; }
    }
  </style>
</head>
<body>

<div class="bg"></div>
<div class="bg-overlay"></div>

<div class="page">

  <!-- Topbar -->
  <header class="topbar">
    <a href="index.php" class="brand">
      <div class="brand-icon">🏥</div>
      <div class="brand-name">Med<span>Care</span></div>
    </a>
    <nav class="nav">
      <a href="welcm.php">🏠 Home</a>
      <a href="dashboard.php">📋 Dashboard</a>
      <a href="booking1.php" class="btn">+ Book Appointment</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <span class="eyebrow">Our Hospital</span>
    <h1>Medi<span>Care</span> Hospital</h1>
    <p>Compassionate care, modern medicine — here for you every day.</p>
    <div class="divider"></div>
  </section>

  <!-- Info Cards -->
  <div class="grid">

    <div class="info-card">
      <div class="card-icon">🕘</div>
      <div class="card-body">
        <div class="card-label">Working Hours</div>
        <div class="card-value">9:30 AM — 8:00 PM<br><small style="color:var(--mint-dim);font-size:13px;">Monday to Saturday</small></div>
      </div>
    </div>

    <div class="info-card">
      <div class="card-icon">✉️</div>
      <div class="card-body">
        <div class="card-label">Email Address</div>
        <div class="card-value"><a href="mailto:medicare01@gmail.com">medicare01@gmail.com</a></div>
      </div>
    </div>

    <div class="info-card">
      <div class="card-icon">📞</div>
      <div class="card-body">
        <div class="card-label">Contact Number</div>
        <div class="card-value"><a href="tel:9376539764">+91 93765 39764</a></div>
      </div>
    </div>

    <div class="info-card">
      <div class="card-icon">📍</div>
      <div class="card-body">
        <div class="card-label">Address</div>
        <div class="card-value">432, Sector 34, ABC<br>Delhi, India</div>
      </div>
    </div>

    <!-- Social -->
    <div class="info-card social-card">
      <div class="card-label">Follow Us</div>
      <img src="social.jpg" class="social-img" alt="Social Media">
    </div>

  </div>

  <footer class="footer">
    &copy; <?= date('Y') ?> MediCare Hospital. All rights reserved.
  </footer>

</div>
</body>
</html>