<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare — Book Appointment</title>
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
      --glass-dark: rgba(20, 60, 50, 0.80);
      --border:   rgba(174, 241, 224, 0.18);
      --input-bg: rgba(255,255,255,0.07);
      --input-border: rgba(174,241,224,0.22);
      --error: #ff6b6b;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      min-height: 100vh;
      background: var(--teal-900);
      color: var(--cream);
      overflow: hidden;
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
      font-size: 14px; font-weight: 500; color: var(--mint-dim); transition: all 0.2s; white-space: nowrap;
    }
    .nav a:hover { background: var(--glass); color: var(--cream); }
    .nav a.active { background: var(--teal-700); color: var(--cream); }

    /* ── Main layout ── */
    .main {
      flex: 1; display: flex; align-items: flex-start; justify-content: center;
      padding: 36px 24px 60px; gap: 24px;
    }

    /* ── Left panel ── */
    .left-panel {
      flex: 0 0 280px;
      display: flex; flex-direction: column; gap: 12px;
      animation: fadeUp 0.5s ease both;
    }
    .panel-hero {
      background: var(--glass); border: 1px solid var(--border);
      border-radius: 18px; padding: 26px 22px;
      backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    }
    .eyebrow {
      font-size: 10px; letter-spacing: 3px; text-transform: uppercase;
      color: var(--mint); font-weight: 500; display: block; margin-bottom: 8px;
    }
    .panel-hero h2 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 28px; font-weight: 700; color: var(--cream); line-height: 1.2; margin-bottom: 10px;
    }
    .panel-hero h2 em { font-style: normal; color: var(--mint); }
    .panel-hero p { font-size: 13px; color: var(--mint-dim); line-height: 1.65; font-weight: 300; }

    .info-item {
      background: var(--glass); border: 1px solid var(--border);
      border-radius: 13px; padding: 14px 16px;
      backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
      display: flex; align-items: center; gap: 12px;
      transition: transform 0.2s;
    }
    .info-item:hover { transform: translateX(4px); }
    .info-item-icon {
      width: 38px; height: 38px; flex-shrink: 0;
      background: rgba(174,241,224,0.1); border-radius: 10px;
      display: flex; align-items: center; justify-content: center; font-size: 17px;
    }
    .info-item-text strong { display: block; font-size: 13px; font-weight: 500; color: var(--cream); }
    .info-item-text span { font-size: 12px; color: var(--mint-dim); }

    /* ── Form card ── */
    .form-card {
      flex: 1; max-width: 560px;
      background: var(--glass); border: 1px solid var(--border);
      border-radius: 20px; padding: 34px 32px;
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
      box-shadow: 0 20px 60px rgba(0,0,0,0.35);
      animation: fadeUp 0.5s 0.1s ease both;
    }

    /* Progress bar */
    .progress-wrap { margin-bottom: 26px; }
    .progress-bar { display: flex; gap: 6px; margin-bottom: 8px; }
    .progress-step {
      flex: 1; height: 3px; border-radius: 3px;
      background: rgba(174,241,224,0.15); transition: background 0.4s;
    }
    .progress-step.done { background: rgba(174,241,224,0.45); }
    .progress-step.active { background: var(--mint); }
    .progress-label { font-size: 11px; color: var(--mint-dim); letter-spacing: 1px; }

    /* Form header */
    .form-header { margin-bottom: 22px; }
    .form-header h2 { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 700; color: var(--cream); }
    .form-header p { font-size: 13px; color: var(--mint-dim); margin-top: 5px; font-weight: 300; }

    /* Steps */
    .step { display: none; }
    .step.visible { display: block; animation: stepIn 0.3s ease both; }

    /* Fields */
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .field { margin-bottom: 14px; }
    .field label {
      display: block; font-size: 11px; font-weight: 500;
      letter-spacing: 1.5px; text-transform: uppercase;
      color: var(--mint-dim); margin-bottom: 6px;
    }
    .field input,
    .field select,
    .field textarea {
      width: 100%; padding: 11px 13px;
      background: var(--input-bg); border: 1px solid var(--input-border);
      border-radius: 10px; outline: none;
      font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--cream);
      transition: all 0.2s; appearance: none; -webkit-appearance: none;
    }
    .field input::placeholder, .field textarea::placeholder { color: rgba(174,241,224,0.28); }
    .field input:focus, .field select:focus, .field textarea:focus {
      border-color: var(--mint-dim);
      background: rgba(174,241,224,0.08);
      box-shadow: 0 0 0 3px rgba(174,241,224,0.07);
    }
    .field input.err { border-color: var(--error); }
    .err-msg { font-size: 11px; color: var(--error); margin-top: 4px; display: none; }
    .field input.err ~ .err-msg { display: block; }
    .field input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1) opacity(0.4); cursor: pointer; }
    .field select option { background: #1a4a40; color: var(--cream); }
    .field textarea { resize: vertical; min-height: 76px; }

    /* Urgency */
    .urgency-row { display: flex; gap: 8px; }
    .urg-btn {
      flex: 1; padding: 9px 4px; border-radius: 8px;
      border: 1px solid var(--input-border); background: var(--input-bg);
      color: var(--mint-dim); font-size: 12px; font-weight: 500;
      cursor: pointer; text-align: center; transition: all 0.2s;
      font-family: 'DM Sans', sans-serif;
    }
    .urg-btn:hover, .urg-btn.sel { background: var(--teal-700); border-color: var(--mint-dim); color: var(--cream); }

    /* Nav */
    .form-nav { display: flex; gap: 10px; margin-top: 22px; }
    .btn-back {
      padding: 11px 20px; border-radius: 10px;
      border: 1px solid var(--border); background: transparent;
      color: var(--mint-dim); font-size: 14px; font-weight: 500;
      cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
    }
    .btn-back:hover { background: var(--glass); color: var(--cream); }
    .btn-next, .btn-submit {
      flex: 1; padding: 13px; border-radius: 10px;
      background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
      border: none; color: var(--cream); font-size: 15px; font-weight: 500;
      cursor: pointer; transition: all 0.25s; font-family: 'DM Sans', sans-serif;
      box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    }
    .btn-next:hover, .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 22px rgba(0,0,0,0.35); }

    /* Summary */
    .summary-row {
      display: flex; justify-content: space-between; align-items: flex-start;
      padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.06); font-size: 14px;
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-row .k { color: var(--mint-dim); font-size: 11px; text-transform: uppercase; letter-spacing: 1px; flex-shrink: 0; width: 120px; }
    .summary-row .v { color: var(--cream); font-weight: 500; text-align: right; }

    /* Animations */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes stepIn { from { opacity: 0; transform: translateX(10px); } to { opacity: 1; transform: translateX(0); } }

    /* Mobile */
    @media (max-width: 900px) {
      .main { flex-direction: column; align-items: center; padding: 20px 16px 48px; }
      .left-panel { flex: none; width: 100%; max-width: 560px; flex-direction: row; flex-wrap: wrap; }
      .panel-hero { flex: 1 1 100%; }
      .info-item { flex: 1 1 calc(50% - 6px); }
    }
    @media (max-width: 600px) {
      .topbar { padding: 12px 16px; }
      .nav a:not(.active) { display: none; }
      .form-card { padding: 22px 16px; }
      .field-row { grid-template-columns: 1fr; }
      .left-panel { flex-direction: column; }
      .info-item { flex: none; }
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
      <a href="contact.php">📋 Contact</a>
      <a href="dashboard.php">📊 Dashboard</a>
      <a href="doc.php">👨‍⚕️ Doctors</a>
      
    </nav>
  </header>

  <main class="main">

    <!-- Left panel -->
    <aside class="left-panel">
      <div class="panel-hero">
        <span class="eyebrow">Book an Appointment</span>
        <h2>Quality Care,<br><em>On Your Time</em></h2>
        <p>Fill in the simple 3-step form to reserve your slot with one of our trusted doctors. Takes less than 2 minutes.</p>
      </div>
      <div class="info-item">
        <div class="info-item-icon">🕘</div>
        <div class="info-item-text"><strong>Working Hours</strong><span>9:30 AM — 8:00 PM</span></div>
      </div>
      <div class="info-item">
        <div class="info-item-icon">📞</div>
        <div class="info-item-text"><strong>Emergency Line</strong><span>+91 93765 39764</span></div>
      </div>
      <div class="info-item">
        <div class="info-item-icon">📍</div>
        <div class="info-item-text"><strong>Location</strong><span>432, Sector 34, Delhi</span></div>
      </div>
    </aside>

    <!-- Form -->
    <div class="form-card">

      <!-- Progress -->
      <div class="progress-wrap">
        <div class="progress-bar">
          <div class="progress-step active" id="p1"></div>
          <div class="progress-step" id="p2"></div>
          <div class="progress-step" id="p3"></div>
        </div>
        <div class="progress-label" id="prog-label">Step 1 of 3</div>
      </div>

      <div class="form-header">
        <h2 id="step-heading">Patient Details</h2>
        <p id="step-desc">Enter your personal information to get started.</p>
      </div>

      <form method="POST" action="db.php" id="bookingForm" novalidate>
        <!-- Hidden fields sent to PHP -->
        <input type="hidden" name="name"    id="h-name">
        <input type="hidden" name="email"   id="h-email">
        <input type="hidden" name="age"     id="h-age">
        <input type="hidden" name="number"  id="h-number">
        <input type="hidden" name="date"    id="h-date">
        <input type="hidden" name="doctor"  id="h-doctor">
        <input type="hidden" name="dept"    id="h-dept">
        <input type="hidden" name="urgency" id="h-urgency">
        <input type="hidden" name="notes"   id="h-notes">

        <!-- Step 1 -->
        <div class="step visible" id="step1">
          <div class="field-row">
            <div class="field">
              <label>Full Name *</label>
              <input type="text" id="f-name" placeholder="Rahul Sharma">
              <div class="err-msg">Enter your full name.</div>
            </div>
            <div class="field">
              <label>Age *</label>
              <input type="number" id="f-age" placeholder="28" min="1" max="120">
              <div class="err-msg">Enter a valid age.</div>
            </div>
          </div>
          <div class="field">
            <label>Email Address *</label>
            <input type="email" id="f-email" placeholder="you@example.com">
            <div class="err-msg">Enter a valid email.</div>
          </div>
          <div class="field">
            <label>Contact Number *</label>
            <input type="tel" id="f-number" placeholder="10-digit mobile number" maxlength="10">
            <div class="err-msg">Enter a valid 10-digit number.</div>
          </div>
          <div class="form-nav">
            <button type="button" class="btn-next" onclick="goStep(2)">Continue →</button>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="step" id="step2">
          <div class="field-row">
            <div class="field">
              <label>Department</label>
              <select id="f-dept">
                <option value="">Select dept.</option>
                <option>General Medicine</option>
                <option>Cardiology</option>
                <option>Orthopaedics</option>
                <option>Paediatrics</option>
                <option>Dermatology</option>
                <option>Neurology</option>
                <option>Gynaecology</option>
                <option>ENT</option>
                <option>Ophthalmology</option>
                <option>Dentistry</option>
              </select>
            </div>
            <div class="field">
              <label>Preferred Doctor</label>
              <input type="text" id="f-doctor" placeholder="Name or 'Any'">
            </div>
          </div>
          <div class="field">
            <label>Appointment Date *</label>
            <input type="date" id="f-date">
            <div class="err-msg">Please select a date.</div>
          </div>
          <div class="field">
            <label>Urgency Level</label>
            <div class="urgency-row">
              <button type="button" class="urg-btn sel" data-val="Routine"  onclick="pickUrg(this)">🟢 Routine</button>
              <button type="button" class="urg-btn"     data-val="Moderate" onclick="pickUrg(this)">🟡 Moderate</button>
              <button type="button" class="urg-btn"     data-val="Urgent"   onclick="pickUrg(this)">🔴 Urgent</button>
            </div>
          </div>
          <div class="field">
            <label>Symptoms / Notes</label>
            <textarea id="f-notes" placeholder="Briefly describe your symptoms or reason for visit…"></textarea>
          </div>
          <div class="form-nav">
            <button type="button" class="btn-back" onclick="goStep(1)">← Back</button>
            <button type="button" class="btn-next" onclick="goStep(3)">Review →</button>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="step" id="step3">
          <div id="summary"></div>
          <div class="form-nav">
            <button type="button" class="btn-back" onclick="goStep(2)">← Edit</button>
            <button type="submit" class="btn-submit" onclick="prepSubmit()">✓ Confirm Booking</button>
          </div>
        </div>

      </form>
    </div>
  </main>
</div>

<script>
  let cur = 1;
  let urgency = 'Routine';

  const meta = {
    1: { heading: 'Patient Details',      desc: 'Enter your personal information to get started.' },
    2: { heading: 'Schedule Your Visit',  desc: 'Choose your date, department and doctor.' },
    3: { heading: 'Review & Confirm',     desc: 'Double-check your details before confirming.' },
  };

  window.addEventListener('DOMContentLoaded', () => {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('f-date').min = today;
  });

  function goStep(n) {
    if (n > cur && !validate(cur)) return;
    document.getElementById('step' + cur).classList.remove('visible');
    cur = n;
    document.getElementById('step' + n).classList.add('visible');

    // Progress
    for (let i = 1; i <= 3; i++) {
      const el = document.getElementById('p' + i);
      el.className = 'progress-step' + (i < n ? ' done' : i === n ? ' active' : '');
    }
    document.getElementById('prog-label').textContent = `Step ${n} of 3`;
    document.getElementById('step-heading').textContent = meta[n].heading;
    document.getElementById('step-desc').textContent    = meta[n].desc;

    if (n === 3) buildSummary();
  }

  function validate(n) {
    let ok = true;
    function chk(id, test) {
      const el = document.getElementById(id);
      const pass = test(el.value.trim());
      el.classList.toggle('err', !pass);
      if (!pass) ok = false;
    }
    if (n === 1) {
      chk('f-name',   v => v.length > 1);
      chk('f-age',    v => v && +v >= 1 && +v <= 120);
      chk('f-email',  v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v));
      chk('f-number', v => /^\d{10}$/.test(v));
    }
    if (n === 2) chk('f-date', v => v !== '');
    return ok;
  }

  function pickUrg(btn) {
    document.querySelectorAll('.urg-btn').forEach(b => b.classList.remove('sel'));
    btn.classList.add('sel');
    urgency = btn.dataset.val;
  }

  function fmtDate(d) {
    if (!d) return '—';
    return new Date(d + 'T00:00:00').toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function buildSummary() {
    const rows = [
      ['Patient Name',  document.getElementById('f-name').value],
      ['Age',           document.getElementById('f-age').value + ' years'],
      ['Email',         document.getElementById('f-email').value],
      ['Contact',       '+91 ' + document.getElementById('f-number').value],
      ['Department',    document.getElementById('f-dept').value || 'Not specified'],
      ['Doctor',        document.getElementById('f-doctor').value || 'Any available'],
      ['Date',          fmtDate(document.getElementById('f-date').value)],
      ['Urgency',       urgency],
      ['Notes',         document.getElementById('f-notes').value || '—'],
    ];
    document.getElementById('summary').innerHTML =
      rows.map(([k, v]) => `<div class="summary-row"><span class="k">${k}</span><span class="v">${v}</span></div>`).join('');
  }

  function prepSubmit() {
    document.getElementById('h-name').value    = document.getElementById('f-name').value;
    document.getElementById('h-email').value   = document.getElementById('f-email').value;
    document.getElementById('h-age').value     = document.getElementById('f-age').value;
    document.getElementById('h-number').value  = document.getElementById('f-number').value;
    document.getElementById('h-date').value    = document.getElementById('f-date').value;
    document.getElementById('h-doctor').value  = document.getElementById('f-doctor').value;
    document.getElementById('h-dept').value    = document.getElementById('f-dept').value;
    document.getElementById('h-urgency').value = urgency;
    document.getElementById('h-notes').value   = document.getElementById('f-notes').value;
  }
</script>

</body>
</html>