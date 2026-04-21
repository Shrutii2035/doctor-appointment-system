<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'project2');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch appointments — adjust column name below if yours differs
$stmt = "SELECT id, name, number, date FROM appointment ORDER BY date";
$result = $conn->query($stmt);

// Count stats
$total = $result->num_rows;
$today = date('Y-m-d');
$upcoming = 0;
$rows = [];
while ($row = $result->fetch_assoc()) {
    if ($row['date'] >= $today) $upcoming++;
    $rows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare — Appointment Dashboard</title>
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
            --glass-dark: rgba(20, 60, 50, 0.75);
            --border:   rgba(174, 241, 224, 0.2);
            --shadow:   0 20px 60px rgba(0,0,0,0.4);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--teal-900);
            min-height: 100vh;
            color: var(--cream);
        }

        /* ── Background ── */
        .bg {
            position: fixed; inset: 0; z-index: 0;
            background-image: url("img2.avif");
            background-size: cover;
            background-position: center;
            filter: blur(5px) brightness(0.55) saturate(1.2);
        }
        .bg-overlay {
            position: fixed; inset: 0; z-index: 1;
            background: linear-gradient(160deg, rgba(20,60,50,0.6) 0%, rgba(10,35,30,0.7) 100%);
        }

        /* ── Layout ── */
        .page {
            position: relative; z-index: 2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
            background: var(--glass-dark);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            position: sticky; top: 0; z-index: 10;
        }

        .brand {
            display: flex; align-items: center; gap: 12px;
            text-decoration: none;
        }
        .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--teal-600), var(--mint));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px; font-weight: 700;
            color: var(--cream);
            letter-spacing: 0.5px;
        }
        .brand-name span { color: var(--mint); }

        .nav-links {
            display: flex; align-items: center; gap: 8px;
        }
        .nav-link {
            padding: 9px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px; font-weight: 500;
            color: var(--mint-dim);
            transition: all 0.2s;
        }
        .nav-link:hover { background: var(--glass); color: var(--cream); }
        .nav-link.active {
            background: var(--teal-700);
            color: var(--cream);
        }
        .nav-btn {
            padding: 9px 22px;
            background: linear-gradient(135deg, var(--teal-600), var(--teal-700));
            border: none; border-radius: 8px;
            color: var(--cream); font-size: 14px; font-weight: 500;
            cursor: pointer; text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        .nav-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,0.3); }

        /* ── Main ── */
        .main {
            flex: 1;
            padding: 32px 48px 64px;
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
        }

        /* ── Page Header ── */
        .page-header {
            margin-bottom: 36px;
            animation: fadeUp 0.5s ease both;
        }
        .page-header .label {
            font-size: 11px; font-weight: 500; letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--mint);
            margin-bottom: 8px;
            display: block;
        }
        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px; font-weight: 700;
            color: var(--cream);
            line-height: 1.1;
        }
        .page-header p {
            margin-top: 10px;
            color: var(--mint-dim);
            font-size: 15px; font-weight: 300;
        }

        /* ── Stats Row ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 36px;
            animation: fadeUp 0.5s 0.1s ease both;
        }
        .stat-card {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 28px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            display: flex; align-items: center; gap: 18px;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 48px; height: 48px;
            background: rgba(174,241,224,0.12);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 40px; font-weight: 700;
            color: var(--mint);
            line-height: 1;
        }
        .stat-label {
            font-size: 12px; font-weight: 400;
            color: var(--mint-dim);
            margin-top: 4px;
            text-transform: uppercase; letter-spacing: 1px;
        }

        /* ── Table Card ── */
        .table-card {
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: var(--shadow);
            animation: fadeUp 0.5s 0.2s ease both;
        }

        .table-toolbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
        }
        .table-toolbar h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px; font-weight: 600; color: var(--cream);
        }
        .table-toolbar .count {
            font-size: 12px; font-weight: 400; color: var(--mint-dim);
            margin-top: 2px;
        }
        .export-btn {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 18px;
            border: 1px solid var(--border);
            border-radius: 8px; background: transparent;
            color: var(--mint-dim); font-size: 13px; cursor: pointer;
            transition: all 0.2s;
        }
        .export-btn:hover { background: var(--glass-dark); color: var(--cream); }

        table {
            width: 100%; border-collapse: collapse;
        }
        thead th {
            padding: 14px 24px;
            text-align: left;
            font-size: 11px; font-weight: 500;
            letter-spacing: 2px; text-transform: uppercase;
            color: var(--mint-dim);
            background: rgba(10,40,34,0.4);
            border-bottom: 1px solid var(--border);
        }
        tbody td {
            padding: 16px 24px;
            font-size: 14px; font-weight: 400;
            color: var(--cream);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            transition: background 0.15s;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: rgba(174,241,224,0.06); }

        .id-badge {
            display: inline-block;
            padding: 3px 10px;
            background: rgba(174,241,224,0.1);
            border: 1px solid rgba(174,241,224,0.2);
            border-radius: 20px;
            font-size: 12px; color: var(--mint);
            font-weight: 500;
        }

        .date-chip {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 13px;
            background: rgba(44,110,96,0.5);
            color: var(--cream);
        }
        .date-chip.upcoming { background: rgba(58,138,120,0.4); color: var(--mint); }
        .date-chip.past { opacity: 0.6; }

        .empty-state {
            text-align: center; padding: 60px 20px;
            color: var(--mint-dim);
        }
        .empty-state .icon { font-size: 48px; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Responsive — Tablet ── */
        @media (max-width: 768px) {
            .topbar { padding: 12px 16px; }
            .nav-links .nav-link { display: none; }
            .main { padding: 20px 16px 40px; }
            .page-header { margin-bottom: 20px; }
            .page-header h1 { font-size: 32px; }
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
            .stat-card { padding: 16px 14px; gap: 12px; }
            .stat-value { font-size: 30px; }
        }

        /* ── Responsive — Mobile: swap table → cards ── */
        @media (max-width: 560px) {
            .page-header h1 { font-size: 28px; }
            .page-header p  { font-size: 13px; }
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat-card { padding: 14px 12px; gap: 10px; }
            .stat-icon { width: 38px; height: 38px; font-size: 18px; }
            .stat-value { font-size: 26px; }
            .stat-label { font-size: 10px; }

            .table-toolbar { flex-direction: column; align-items: flex-start; gap: 10px; }
            .export-btn { width: 100%; justify-content: center; }

            /* Hide normal table, show card list */
            .desktop-table { display: none; }
            .mobile-cards  { display: block; }
        }

        /* Show desktop table, hide mobile cards by default */
        .mobile-cards { display: none; }

        /* Mobile appointment card */
        .appt-card {
            padding: 16px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; flex-direction: column; gap: 8px;
        }
        .appt-card:last-child { border-bottom: none; }
        .appt-card-top {
            display: flex; justify-content: space-between; align-items: center;
        }
        .appt-name {
            font-size: 15px; font-weight: 500; color: var(--cream);
        }
        .appt-card-meta {
            display: flex; gap: 10px; align-items: center; flex-wrap: wrap;
        }
        .appt-meta-item {
            font-size: 12px; color: var(--mint-dim);
            display: flex; align-items: center; gap: 4px;
        }
    </style>
</head>
<body>

<div class="bg"></div>
<div class="bg-overlay"></div>

<div class="page">

    <!-- ── Topbar ── -->
    <header class="topbar">
        <a href="index.php" class="brand">
            <div class="brand-icon">🏥</div>
            <div class="brand-name">Med<span>Care</span></div>
        </a>

        <nav class="nav-links">
            <a href="welcm.php" class="nav-link">🏠 Home</a>
            <a href="dashboard.php" class="nav-link active">📋 Dashboard</a>
           
            <a href="booking1.php" class="nav-btn">+ New Appointment</a>
        </nav>
    </header>

    <!-- ── Main Content ── -->
    <main class="main">

        <!-- Page Header -->
        <div class="page-header">
            <span class="label">Admin Panel</span>
            <h1>Appointment Dashboard</h1>
            <p>Manage and view all scheduled patient appointments.</p>
        </div>

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div>
                    <div class="stat-value"><?= $total ?></div>
                    <div class="stat-label">Total Appointments</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div>
                    <div class="stat-value"><?= $upcoming ?></div>
                    <div class="stat-label">Upcoming</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div>
                    <div class="stat-value"><?= $total - $upcoming ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-toolbar">
                <div>
                    <h2>All Appointments</h2>
                    <div class="count"><?= $total ?> records found</div>
                </div>
                <button class="export-btn" onclick="window.print()">⬇ Export</button>
            </div>

            <table class="desktop-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient Name</th>
                        <th>Contact No.</th>
                        <th>Appointment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rows)): ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><span class="id-badge">#<?= htmlspecialchars($row['id']) ?></span></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['number']) ?></td>
                                <td>
                                    <?php
                                        $isUpcoming = $row['date'] >= $today;
                                        $cls = $isUpcoming ? 'upcoming' : 'past';
                                        $icon = $isUpcoming ? '🟢' : '⚪';
                                        $formatted = date('d M Y', strtotime($row['date']));
                                    ?>
                                    <span class="date-chip <?= $cls ?>"><?= $icon ?> <?= $formatted ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="icon">📭</div>
                                    <p>No appointments found. Book one to get started.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Mobile card list -->
            <div class="mobile-cards">
                <?php if (!empty($rows)): ?>
                    <?php foreach ($rows as $row): ?>
                        <?php
                            $isUpcoming = $row['date'] >= $today;
                            $cls = $isUpcoming ? 'upcoming' : 'past';
                            $icon = $isUpcoming ? '🟢' : '⚪';
                            $formatted = date('d M Y', strtotime($row['date']));
                        ?>
                        <div class="appt-card">
                            <div class="appt-card-top">
                                <span class="appt-name"><?= htmlspecialchars($row['name']) ?></span>
                                <span class="id-badge">#<?= htmlspecialchars($row['id']) ?></span>
                            </div>
                            <div class="appt-card-meta">
                                <span class="appt-meta-item">📞 <?= htmlspecialchars($row['number']) ?></span>
                                <span class="date-chip <?= $cls ?>" style="font-size:12px;padding:3px 10px;"><?= $icon ?> <?= $formatted ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="icon">📭</div>
                        <p>No appointments found. Book one to get started.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

</body>
</html>
<?php $conn->close(); ?>