<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare — Our Doctors</title>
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
      background-size: cover; background-position: center;
      filter: blur(5px) brightness(0.5) saturate(1.2);
    }
    .bg-overlay {
      position: fixed; inset: 0; z-index: 1;
      background: linear-gradient(160deg, rgba(15,50,42,0.65) 0%, rgba(8,30,25,0.78) 100%);
    }

    .page { position: relative; z-index: 2; min-height: 100vh; display: flex; flex-direction: column; }

    /* ── Topbar ── */
    .topbar {
      position: sticky; top: 0; z-index: 20;
      display: flex; align-items: center; justify-content: space-between;
      padding: 14px 40px;
      background: var(--glass-dark);
      border-bottom: 1px solid var(--border);
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
    }
    .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, var(--teal-600), var(--mint));
      border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .brand-name { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 700; color: var(--cream); }
    .brand-name span { color: var(--mint); }

    .nav { display: flex; align-items: center; gap: 4px; }
    .nav a {
      padding: 8px 16px; border-radius: 8px;
      text-decoration: none; font-size: 14px; font-weight: 500;
      color: var(--mint-dim); transition: all 0.2s; white-space: nowrap;
    }
    .nav a:hover { background: var(--glass); color: var(--cream); }
    .nav a.active { background: var(--teal-700); color: var(--cream); }
    .nav a.btn {
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream); box-shadow: 0 2px 10px rgba(0,0,0,0.25); margin-left: 4px;
    }
    .nav a.btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.35); }

    /* ── Main ── */
    .main { flex: 1; padding: 40px 40px 60px; max-width: 1060px; width: 100%; margin: 0 auto; }

    /* ── Page header ── */
    .page-header { text-align: center; margin-bottom: 40px; animation: fadeUp 0.5s ease both; }
    .page-header .eyebrow {
      display: inline-block; font-size: 11px; font-weight: 500; letter-spacing: 3px;
      text-transform: uppercase; color: var(--mint);
      padding: 4px 14px; border: 1px solid rgba(174,241,224,0.25);
      border-radius: 20px; background: rgba(174,241,224,0.07); margin-bottom: 12px;
    }
    .page-header h1 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 52px; font-weight: 700; color: var(--cream); line-height: 1.1;
    }
    .page-header h1 span { color: var(--mint); }
    .page-header p { margin-top: 10px; color: var(--mint-dim); font-size: 15px; font-weight: 300; }
    .header-divider {
      width: 50px; height: 2px; margin: 18px auto 0;
      background: linear-gradient(90deg, var(--teal-600), var(--mint)); border-radius: 2px;
    }

    /* ── Specialty section label ── */
    .section-label {
      display: flex; align-items: center; gap: 14px;
      margin: 36px 0 18px;
      animation: fadeUp 0.5s ease both;
    }
    .section-label span {
      font-size: 11px; font-weight: 500; letter-spacing: 2.5px;
      text-transform: uppercase; color: var(--mint-dim); white-space: nowrap;
    }
    .section-label::after {
      content: ''; flex: 1; height: 1px; background: var(--border);
    }

    /* ── Doctor cards grid ── */
    .doctors-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      animation: fadeUp 0.5s 0.1s ease both;
    }

    .doc-card {
      background: var(--glass);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 26px 22px;
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
      display: flex; flex-direction: column; gap: 14px;
      transition: transform 0.22s, box-shadow 0.22s;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      text-align: left;
    }
    .doc-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 32px rgba(0,0,0,0.35);
    }

    .doc-card-top { display: flex; align-items: center; gap: 14px; }

    .doc-avatar {
      width: 52px; height: 52px; flex-shrink: 0;
      border-radius: 14px;
      background: linear-gradient(135deg, var(--teal-700), var(--teal-600));
      border: 1px solid rgba(174,241,224,0.2);
      display: flex; align-items: center; justify-content: center;
      font-size: 24px;
    }

    .doc-meta {}
    .doc-name {
      font-size: 15px; font-weight: 500; color: var(--cream); line-height: 1.3;
    }
    .doc-specialty {
      display: inline-block; margin-top: 4px;
      font-size: 11px; font-weight: 500; letter-spacing: 1.5px;
      text-transform: uppercase; color: var(--mint);
      padding: 2px 8px;
      background: rgba(174,241,224,0.1);
      border: 1px solid rgba(174,241,224,0.2);
      border-radius: 20px;
    }

    .doc-divider { height: 1px; background: var(--border); }

    .doc-schedule { display: flex; flex-direction: column; gap: 8px; }
    .schedule-row { display: flex; align-items: center; gap: 10px; }
    .schedule-icon {
      width: 28px; height: 28px; flex-shrink: 0;
      background: rgba(174,241,224,0.08);
      border-radius: 7px;
      display: flex; align-items: center; justify-content: center;
      font-size: 13px;
    }
    .schedule-text { font-size: 13px; color: var(--mint-dim); font-weight: 400; }
    .schedule-text strong { color: var(--cream); font-weight: 500; }

    .doc-book {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      padding: 9px 0; border-radius: 10px; width: 100%;
      background: rgba(174,241,224,0.08);
      border: 1px solid rgba(174,241,224,0.18);
      color: var(--mint); font-size: 13px; font-weight: 500;
      text-decoration: none;
      transition: all 0.2s;
    }
    .doc-book:hover {
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream); border-color: transparent;
    }

    /* ── Footer ── */
    .footer { text-align: center; padding: 16px 24px 28px; font-size: 12px; color: rgba(174,241,224,0.3); }

    /* ── Animation ── */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Responsive ── */
    @media (max-width: 860px) {
      .doctors-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
      .topbar { padding: 12px 16px; }
      .nav a:not(.btn):not(.active) { display: none; }
      .main { padding: 24px 16px 48px; }
      .page-header h1 { font-size: 34px; }
      .doctors-grid { grid-template-columns: 1fr; }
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
      <a href="welcm.php">🏠 Home</a>
      <a href="dashboard.php">📊 Dashboard</a>
      <a href="contact.php">📋 Contact</a>
      <a href="doc.php" class="active">👨‍⚕️ Doctors</a>
      <a href="dr_appointment.php" class="btn">+ Book Appointment</a>
    </nav>
  </header>

  <main class="main">

    <!-- Page Header -->
    <div class="page-header">
      <span class="eyebrow">Medical Team</span>
      <h1>Meet Our <span>Specialists</span></h1>
      <p>Experienced doctors across multiple disciplines, here to care for you.</p>
      <div class="header-divider"></div>
    </div>

    <!-- Section 1 -->
    <div class="section-label"><span>Neurology · Cardiology · Radiology</span></div>
    <div class="doctors-grid">

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">🧠</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Aditya Iyer</div>
            <span class="doc-specialty">Neurologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Monday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕕</div>
            <div class="schedule-text">6:00 PM — 8:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">❤️</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Kiran Choudhary</div>
            <span class="doc-specialty">Cardiologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Tuesday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕔</div>
            <div class="schedule-text">5:00 PM — 7:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">🔬</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Shruti Pawar</div>
            <span class="doc-specialty">Radiologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Wednesday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕕</div>
            <div class="schedule-text">6:00 PM — 8:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

    </div>

    <!-- Section 2 -->
    <div class="section-label"><span>Dermatology · Oncology · Endocrinology</span></div>
    <div class="doctors-grid">

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">🩺</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Varun Taneja</div>
            <span class="doc-specialty">Dermatologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Monday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕓</div>
            <div class="schedule-text">4:00 PM — 5:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">🎗️</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Vikram Sinha</div>
            <span class="doc-specialty">Oncologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Friday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕙</div>
            <div class="schedule-text">10:00 AM — 1:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

      <div class="doc-card">
        <div class="doc-card-top">
          <div class="doc-avatar">⚗️</div>
          <div class="doc-meta">
            <div class="doc-name">Dr. Arjun Khanna</div>
            <span class="doc-specialty">Endocrinologist</span>
          </div>
        </div>
        <div class="doc-divider"></div>
        <div class="doc-schedule">
          <div class="schedule-row">
            <div class="schedule-icon">📅</div>
            <div class="schedule-text"><strong>Saturday</strong></div>
          </div>
          <div class="schedule-row">
            <div class="schedule-icon">🕒</div>
            <div class="schedule-text">3:00 PM — 5:00 PM</div>
          </div>
        </div>
        <a href="dr_appointment.php" class="doc-book">📋 Book Appointment</a>
      </div>

    </div>

  </main>

  <footer class="footer">
    &copy; <?php echo date('Y'); ?> MediCare Hospital. All rights reserved.
  </footer>

</div>
</body>
</html>