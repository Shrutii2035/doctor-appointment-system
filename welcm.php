<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare Hospital — Home</title>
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
      --glass:    rgba(44, 110, 96, 0.50);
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
      background: linear-gradient(160deg, rgba(15,50,42,0.65) 0%, rgba(8,30,25,0.78) 100%);
    }

    /* ── Page wrapper ── */
    .page {
      position: relative; z-index: 2;
      min-height: 100vh;
      display: flex; flex-direction: column;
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
      display: flex; align-items: center; gap: 4px;
    }
    .nav a {
      padding: 8px 16px; border-radius: 8px;
      text-decoration: none; font-size: 14px; font-weight: 500;
      color: var(--mint-dim); transition: all 0.2s;
      white-space: nowrap;
    }
    .nav a:hover { background: var(--glass); color: var(--cream); }
    .nav a.active { background: var(--teal-700); color: var(--cream); }
    .nav a.btn {
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream);
      box-shadow: 0 2px 10px rgba(0,0,0,0.25);
      margin-left: 4px;
    }
    .nav a.btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.35); background: var(--teal-700); }

    /* ── Hero ── */
    .hero {
      flex: 1;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center;
      padding: 70px 24px 40px;
      animation: fadeUp 0.6s ease both;
    }

    .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      font-size: 11px; font-weight: 500; letter-spacing: 3px;
      text-transform: uppercase; color: var(--mint);
      padding: 5px 16px;
      border: 1px solid rgba(174,241,224,0.25);
      border-radius: 20px;
      background: rgba(174,241,224,0.07);
      margin-bottom: 24px;
    }
    .hero-badge::before { content: "✦"; font-size: 9px; }

    .hero h1 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 68px; font-weight: 700;
      color: var(--cream); line-height: 1.05;
      max-width: 700px;
    }
    .hero h1 em {
      font-style: normal; color: var(--mint);
    }

    .hero-sub {
      margin-top: 16px;
      font-size: 16px; font-weight: 300;
      color: var(--mint-dim);
      max-width: 480px; line-height: 1.6;
    }

    .hero-divider {
      width: 50px; height: 2px;
      background: linear-gradient(90deg, var(--teal-600), var(--mint));
      border-radius: 2px; margin: 28px auto;
    }

    /* Book CTA */
    .cta-group {
      display: flex; align-items: center; justify-content: center;
      gap: 14px; flex-wrap: wrap;
      margin-bottom: 60px;
    }
    .cta-primary {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 34px; border-radius: 50px;
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream); font-size: 15px; font-weight: 500;
      text-decoration: none;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      transition: all 0.25s;
    }
    .cta-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,0.4); }

    .cta-secondary {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 13px 28px; border-radius: 50px;
      border: 1px solid var(--border);
      color: var(--mint-dim); font-size: 15px; font-weight: 500;
      text-decoration: none;
      background: rgba(174,241,224,0.05);
      transition: all 0.25s;
    }
    .cta-secondary:hover { background: var(--glass); color: var(--cream); transform: translateY(-2px); }

    /* ── Stats strip ── */
    .stats-strip {
      display: flex; justify-content: center; gap: 0;
      flex-wrap: wrap;
      max-width: 680px; width: 100%; margin: 0 auto 60px;
      background: var(--glass);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      animation: fadeUp 0.6s 0.1s ease both;
    }
    .stat {
      flex: 1; min-width: 140px;
      padding: 22px 20px; text-align: center;
      border-right: 1px solid var(--border);
    }
    .stat:last-child { border-right: none; }
    .stat-num {
      font-family: 'Cormorant Garamond', serif;
      font-size: 36px; font-weight: 700; color: var(--mint);
      line-height: 1;
    }
    .stat-lbl {
      font-size: 11px; font-weight: 400;
      color: var(--mint-dim); margin-top: 5px;
      text-transform: uppercase; letter-spacing: 1.5px;
    }

    /* ── About card ── */
    .about-wrap {
      max-width: 860px; width: 100%;
      margin: 0 auto; padding: 0 24px 60px;
      animation: fadeUp 0.6s 0.2s ease both;
    }
    .about-card {
      background: var(--glass);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 40px 44px;
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      box-shadow: 0 20px 60px rgba(0,0,0,0.35);
      text-align: left;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }
    .about-left {}
    .about-eyebrow {
      font-size: 10px; font-weight: 500; letter-spacing: 3px;
      text-transform: uppercase; color: var(--mint);
      margin-bottom: 12px; display: block;
    }
    .about-card h2 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 34px; font-weight: 700;
      color: var(--cream); line-height: 1.15;
      margin-bottom: 16px;
    }
    .about-card p {
      font-size: 14px; font-weight: 300;
      color: var(--mint-dim); line-height: 1.75;
    }
    .about-card strong { color: var(--cream); font-weight: 500; }

    .about-right {
      display: flex; flex-direction: column; gap: 14px;
      justify-content: center;
    }
    .feature {
      display: flex; align-items: flex-start; gap: 14px;
      padding: 16px 18px;
      background: rgba(174,241,224,0.05);
      border: 1px solid rgba(174,241,224,0.1);
      border-radius: 12px;
    }
    .feature-icon {
      width: 38px; height: 38px; flex-shrink: 0;
      background: rgba(174,241,224,0.1);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
    }
    .feature-text strong {
      display: block; font-size: 14px; font-weight: 500;
      color: var(--cream); margin-bottom: 3px;
    }
    .feature-text span {
      font-size: 12px; color: var(--mint-dim); font-weight: 300;
    }

    /* ── Footer ── */
    .footer {
      text-align: center;
      padding: 16px 24px 28px;
      font-size: 12px; color: rgba(174,241,224,0.3);
    }

    /* ── Animation ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Mobile ── */
    @media (max-width: 768px) {
      .topbar { padding: 12px 16px; }
      .nav a:not(.btn):not(.active) { display: none; }
      .hero { padding: 48px 16px 28px; }
      .hero h1 { font-size: 40px; }
      .hero-sub { font-size: 14px; }
      .stats-strip { margin: 0 16px 40px; }
      .about-wrap { padding: 0 16px 48px; }
      .about-card {
        grid-template-columns: 1fr;
        padding: 28px 22px; gap: 24px;
      }
      .about-card h2 { font-size: 26px; }
    }
    @media (max-width: 480px) {
      .hero h1 { font-size: 32px; }
      .stat { min-width: 100px; padding: 16px 12px; }
      .stat-num { font-size: 28px; }
    }
  </style>
</head>
<body>

<div class="bg"></div>
<div class="bg-overlay"></div>

<div class="page">

  <!-- Topbar -->
  <header class="topbar">
    <a href="welcm.php" class="brand">
      <div class="brand-icon">🏥</div>
      <div class="brand-name">Med<span>Care</span></div>
    </a>
    <nav class="nav">
      <a href="welcm.php" class="active">🏠 Home</a>
      <a href="contact.php">📋 Contact</a>
      <a href="dashboard.php">📊 Dashboard</a>
      <a href="doc.php">👨‍⚕️ Doctors</a>
      <a href="dr_appointment.php" class="btn">+ Book Appointment</a>
    </nav>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-badge">Doctor Appointment System</div>

    <h1>Your Health,<br>Our <em>Priority</em></h1>

    <p class="hero-sub">
      Seamlessly connect with trusted medical professionals.
      Book appointments, track visits, and manage your healthcare — all in one place.
    </p>

    <div class="hero-divider"></div>

    <div class="cta-group">
      <a href="dr_appointment.php" class="cta-primary">📅 Book an Appointment</a>
      <a href="dashboard.php" class="cta-secondary">📋 Check Appointments</a>
    </div>

    <!-- Stats -->
    <div class="stats-strip">
      <div class="stat">
        <div class="stat-num">50+</div>
        <div class="stat-lbl">Doctors</div>
      </div>
      <div class="stat">
        <div class="stat-num">10k+</div>
        <div class="stat-lbl">Patients Served</div>
      </div>
      <div class="stat">
        <div class="stat-num">15+</div>
        <div class="stat-lbl">Specialties</div>
      </div>
      <div class="stat">
        <div class="stat-num">24/7</div>
        <div class="stat-lbl">Support</div>
      </div>
    </div>
  </section>

  <!-- About -->
  <div class="about-wrap">
    <div class="about-card">
      <div class="about-left">
        <span class="about-eyebrow">Who We Are</span>
        <h2>Trusted Care,<br>Every Step</h2>
        <p>
          Welcome to <strong>MediCare Hospital's</strong> Doctor Appointment System — your one-stop solution for seamless healthcare scheduling.<br><br>
          Our platform connects patients with trusted medical professionals, making healthcare <strong>simple, fast, and accessible</strong> from anywhere.
        </p>
      </div>
      <div class="about-right">
        <div class="feature">
          <div class="feature-icon">🗓️</div>
          <div class="feature-text">
            <strong>Easy Scheduling</strong>
            <span>Book appointments in seconds, no waiting on hold</span>
          </div>
        </div>
        <div class="feature">
          <div class="feature-icon">👨‍⚕️</div>
          <div class="feature-text">
            <strong>Expert Doctors</strong>
            <span>Access specialists across 15+ medical departments</span>
          </div>
        </div>
        <div class="feature">
          <div class="feature-icon">🔒</div>
          <div class="feature-text">
            <strong>Private & Secure</strong>
            <span>Your health data is always safe with us</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer">
    &copy; <?php echo date('Y'); ?> MediCare Hospital. All rights reserved.
  </footer>

</div>
</body>
</html>