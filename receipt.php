<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare — Appointment Details</title>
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
      --glass:    rgba(44, 110, 96, 0.52);
      --glass-dark: rgba(20, 60, 50, 0.82);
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
      padding: 8px 16px; border-radius: 8px; text-decoration: none;
      font-size: 14px; font-weight: 500; color: var(--mint-dim); transition: all 0.2s;
    }
    .nav a:hover { background: var(--glass); color: var(--cream); }
    .nav a.btn {
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      color: var(--cream); box-shadow: 0 2px 10px rgba(0,0,0,0.25);
    }
    .nav a.btn:hover { transform: translateY(-1px); }

    /* ── Main ── */
    .main {
      flex: 1; display: flex; align-items: flex-start;
      justify-content: center; padding: 40px 24px 60px;
    }

    /* ── Receipt card ── */
    .receipt {
      width: 100%; max-width: 600px;
      animation: fadeUp 0.5s ease both;
    }

    /* Header section */
    .receipt-header {
      background: var(--glass);
      border: 1px solid var(--border);
      border-radius: 20px 20px 0 0;
      padding: 32px 36px 24px;
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
      text-align: center;
      border-bottom: 1px dashed rgba(174,241,224,0.2);
    }
    .receipt-header .hosp-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 36px; font-weight: 700; color: var(--cream);
      margin-bottom: 4px;
    }
    .receipt-header .hosp-name span { color: var(--mint); }
    .receipt-header .hosp-sub {
      font-size: 13px; color: var(--mint-dim); font-weight: 300;
      line-height: 1.6;
    }

    /* Status badge */
    .status-badge {
      display: inline-flex; align-items: center; gap: 7px;
      margin-top: 16px; padding: 6px 18px;
      background: rgba(107,255,184,0.1);
      border: 1px solid rgba(107,255,184,0.25);
      border-radius: 20px;
      font-size: 12px; font-weight: 500; color: #6bffb8;
      letter-spacing: 0.5px;
    }
    .status-dot {
      width: 7px; height: 7px; border-radius: 50%;
      background: #6bffb8;
      animation: pulse 2s infinite;
    }

    /* Body section */
    .receipt-body {
      background: var(--glass);
      border: 1px solid var(--border);
      border-top: none;
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
      padding: 28px 36px;
    }

    .section-label {
      font-size: 10px; font-weight: 500; letter-spacing: 3px;
      text-transform: uppercase; color: var(--mint);
      margin-bottom: 16px; display: block;
    }

    .detail-row {
      display: flex; align-items: flex-start;
      padding: 13px 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
      gap: 16px;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-icon {
      width: 36px; height: 36px; flex-shrink: 0;
      background: rgba(174,241,224,0.08);
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px;
    }
    .detail-content { flex: 1; min-width: 0; }
    .detail-label {
      font-size: 10px; font-weight: 500; letter-spacing: 1.5px;
      text-transform: uppercase; color: var(--mint-dim); margin-bottom: 3px;
    }
    .detail-value {
      font-size: 15px; font-weight: 400; color: var(--cream);
      word-break: break-word;
    }
    .detail-value.mono {
      font-family: monospace; font-size: 14px; color: var(--mint);
      background: rgba(174,241,224,0.07);
      display: inline-block; padding: 2px 10px; border-radius: 6px;
    }

    /* Divider with label */
    .dashed-divider {
      border: none;
      border-top: 1px dashed rgba(174,241,224,0.18);
      margin: 20px 0;
    }

    /* Footer section */
    .receipt-footer {
      background: var(--glass);
      border: 1px solid var(--border);
      border-top: none;
      border-radius: 0 0 20px 20px;
      padding: 20px 36px 28px;
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
    }

    .action-row {
      display: flex; gap: 10px;
    }
    .btn-print {
      flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
      padding: 13px;
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      border: none; border-radius: 10px;
      color: var(--cream); font-size: 14px; font-weight: 500;
      cursor: pointer; font-family: 'DM Sans', sans-serif;
      transition: all 0.2s; box-shadow: 0 4px 14px rgba(0,0,0,0.25);
    }
    .btn-print:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,0,0,0.35); }
    .btn-back {
      display: flex; align-items: center; justify-content: center; gap: 8px;
      padding: 13px 20px;
      border: 1px solid var(--border); border-radius: 10px;
      background: transparent; color: var(--mint-dim);
      font-size: 14px; font-weight: 500;
      cursor: pointer; font-family: 'DM Sans', sans-serif;
      transition: all 0.2s; text-decoration: none;
    }
    .btn-back:hover { background: var(--glass); color: var(--cream); }

    .receipt-note {
      margin-top: 14px; font-size: 12px;
      color: rgba(174,241,224,0.3); text-align: center; line-height: 1.5;
    }

    /* ── Not found state ── */
    .not-found {
      text-align: center; padding: 60px 24px;
      animation: fadeUp 0.5s ease both;
    }
    .not-found .icon { font-size: 52px; margin-bottom: 16px; }
    .not-found h2 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 30px; color: var(--cream); margin-bottom: 10px;
    }
    .not-found p { font-size: 14px; color: var(--mint-dim); margin-bottom: 24px; }
    .not-found a {
      display: inline-block; padding: 11px 28px; border-radius: 10px;
      background: var(--teal-700); color: var(--cream); text-decoration: none;
      font-size: 14px; font-weight: 500; transition: all 0.2s;
    }
    .not-found a:hover { background: var(--teal-600); }

    /* ── Print styles ── */
    @media print {
      .bg, .bg-overlay, .topbar, .btn-print, .btn-back, .action-row, .receipt-note { display: none !important; }
      body { background: #fff !important; color: #000 !important; }
      .page { display: block; }
      .main { padding: 0; }
      .receipt { max-width: 100%; }
      .receipt-header, .receipt-body, .receipt-footer {
        background: #fff !important;
        border-color: #ccc !important;
        backdrop-filter: none !important;
      }
      .hosp-name { color: #1a4a40 !important; }
      .hosp-name span, .section-label, .status-badge { color: #2e6e60 !important; }
      .detail-label { color: #555 !important; }
      .detail-value, .hosp-sub, .receipt-note { color: #222 !important; }
      .detail-value.mono { background: #f0f0f0 !important; color: #1a4a40 !important; }
      .status-badge { border-color: #2e6e60 !important; background: #f0faf6 !important; }
    }

    /* ── Animations ── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.5; transform: scale(0.85); }
    }

    /* ── Mobile ── */
    @media (max-width: 600px) {
      .topbar { padding: 12px 16px; }
      .nav a:not(.btn) { display: none; }
      .main { padding: 24px 16px 48px; }
      .receipt-header, .receipt-body, .receipt-footer { padding-left: 20px; padding-right: 20px; }
      .receipt-header .hosp-name { font-size: 28px; }
    }
  </style>
</head>
<body>

<?php
$conn = new mysqli('localhost', 'root', '', 'project2');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$appointment_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT * FROM appointment WHERE id = ?");
$stmt->bind_param("i", $appointment_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->num_rows > 0 ? $result->fetch_assoc() : null;
$stmt->close();
$conn->close();

// Format date nicely
$formattedDate = '—';
if ($row && !empty($row['date'])) {
    $dt = new DateTime($row['date']);
    $formattedDate = $dt->format('d M Y');
    $dayName = $dt->format('l');
}
?>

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
      <a href="dr_appointment.php" class="btn">+ Book Appointment</a>
    </nav>
  </header>

  <main class="main">

    <?php if ($row): ?>

    <div class="receipt">

      <!-- Header -->
      <div class="receipt-header">
        <div class="hosp-name">Medi<span>Care</span> Hospital</div>
        <div class="hosp-sub">
          432, Sector 34, ABC, Delhi &nbsp;·&nbsp;
          +91 93765 39764 &nbsp;·&nbsp;
          medicare01@gmail.com
        </div>
        <div class="status-badge">
          <span class="status-dot"></span>
          Appointment Confirmed
        </div>
      </div>

      <!-- Body -->
      <div class="receipt-body">

        <span class="section-label">Appointment Receipt</span>

        <div class="detail-row">
          <div class="detail-icon">🔖</div>
          <div class="detail-content">
            <div class="detail-label">Appointment ID</div>
            <div class="detail-value mono">#<?= htmlspecialchars($row['id']) ?></div>
          </div>
        </div>

        <div class="detail-row">
          <div class="detail-icon">👤</div>
          <div class="detail-content">
            <div class="detail-label">Patient Name</div>
            <div class="detail-value"><?= htmlspecialchars($row['name']) ?></div>
          </div>
        </div>

        <?php if (!empty($row['email'])): ?>
        <div class="detail-row">
          <div class="detail-icon">✉️</div>
          <div class="detail-content">
            <div class="detail-label">Email Address</div>
            <div class="detail-value"><?= htmlspecialchars($row['email']) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($row['number'])): ?>
        <div class="detail-row">
          <div class="detail-icon">📞</div>
          <div class="detail-content">
            <div class="detail-label">Contact Number</div>
            <div class="detail-value">+91 <?= htmlspecialchars($row['number']) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($row['age'])): ?>
        <div class="detail-row">
          <div class="detail-icon">🎂</div>
          <div class="detail-content">
            <div class="detail-label">Age</div>
            <div class="detail-value"><?= htmlspecialchars($row['age']) ?> years</div>
          </div>
        </div>
        <?php endif; ?>

        <hr class="dashed-divider">
        <span class="section-label">Schedule</span>

        <div class="detail-row">
          <div class="detail-icon">📅</div>
          <div class="detail-content">
            <div class="detail-label">Appointment Date</div>
            <div class="detail-value"><?= $formattedDate ?><?= isset($dayName) ? " <span style='color:var(--mint-dim);font-size:13px;'>({$dayName})</span>" : '' ?></div>
          </div>
        </div>

        <?php if (!empty($row['dept'])): ?>
        <div class="detail-row">
          <div class="detail-icon">🏥</div>
          <div class="detail-content">
            <div class="detail-label">Department</div>
            <div class="detail-value"><?= htmlspecialchars($row['dept']) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($row['doctor'])): ?>
        <div class="detail-row">
          <div class="detail-icon">👨‍⚕️</div>
          <div class="detail-content">
            <div class="detail-label">Doctor</div>
            <div class="detail-value"><?= htmlspecialchars($row['doctor']) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($row['urgency'])): ?>
        <div class="detail-row">
          <div class="detail-icon">⚡</div>
          <div class="detail-content">
            <div class="detail-label">Urgency</div>
            <div class="detail-value"><?= htmlspecialchars($row['urgency']) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($row['notes'])): ?>
        <div class="detail-row">
          <div class="detail-icon">📝</div>
          <div class="detail-content">
            <div class="detail-label">Notes / Symptoms</div>
            <div class="detail-value" style="font-size:14px;color:var(--mint-dim);"><?= htmlspecialchars($row['notes']) ?></div>
          </div>
        </div>
        <?php endif; ?>

      </div>

      <!-- Footer / Actions -->
      <div class="receipt-footer">
        <div class="action-row">
          <a href="dashboard.php" class="btn-back">← Dashboard</a>
          <button class="btn-print" onclick="window.print()">🖨️ Print Receipt</button>
        </div>
        <p class="receipt-note">
          Please carry a printed or digital copy of this receipt on your appointment day.<br>
          For queries call <strong>+91 93765 39764</strong> or email <strong>medicare01@gmail.com</strong>
        </p>
      </div>

    </div>

    <?php else: ?>

    <div class="not-found">
      <div class="icon">📭</div>
      <h2>Appointment Not Found</h2>
      <p>We couldn't find an appointment with that ID. Please check and try again.</p>
      <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <?php endif; ?>

  </main>
</div>

</body>
</html>