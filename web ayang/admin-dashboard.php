<?php
session_start();
include 'koneksi.php';

// Lindungi halaman agar hanya admin yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

// Proses ubah status reservasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id     = (int) $_POST['id'];
    $status = $_POST['status'];
    $allowed = ['Pending', 'Confirmed', 'Completed'];

    if (in_array($status, $allowed, true)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE reservations SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: admin-dashboard.php");
    exit;
}

// Proses tambah reservasi baru dari modal admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_reservation') {
    $customer_name = trim($_POST['customer_name']);
    $client_tag    = trim($_POST['client_tag']) ?: 'Atelier Client';
    $instagram     = trim($_POST['instagram']);
    $phone         = trim($_POST['phone']) ?: '-';
    $dress_piece   = trim($_POST['dress_piece']);
    $dress_meta    = trim($_POST['dress_meta']) ?: 'Size M • 3 Hari';
    $rental_start  = $_POST['rental_start'];
    $rental_end    = $_POST['rental_end'];
    $rental_note   = trim($_POST['rental_note']) ?: 'Atelier Pickup';
    $status        = $_POST['status'] ?? 'Pending';

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO reservations (customer_name, client_tag, instagram, phone, dress_piece, dress_meta, rental_start, rental_end, rental_note, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssss",
        $customer_name,
        $client_tag,
        $instagram,
        $phone,
        $dress_piece,
        $dress_meta,
        $rental_start,
        $rental_end,
        $rental_note,
        $status
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin-dashboard.php");
    exit;
}

// Proses hapus reservasi
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM reservations WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin-dashboard.php");
    exit;
}

// Hitung statistik ringkas
$counts = ['All' => 0, 'Pending' => 0, 'Confirmed' => 0, 'Completed' => 0];
$res_stats = mysqli_query($koneksi, "SELECT status, COUNT(*) AS total FROM reservations GROUP BY status");
while ($row = mysqli_fetch_assoc($res_stats)) {
    $counts[$row['status']] = (int) $row['total'];
    $counts['All'] += (int) $row['total'];
}

// Filter & pencarian
$filter_status = $_GET['status'] ?? 'All';
$search_q      = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM reservations WHERE 1=1";
$params = [];
$types = "";

if (in_array($filter_status, ['Pending', 'Confirmed', 'Completed'], true)) {
    $sql .= " AND status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

if ($search_q !== '') {
    $sql .= " AND (customer_name LIKE ? OR instagram LIKE ? OR dress_piece LIKE ?)";
    $like = "%" . $search_q . "%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

$sql .= " ORDER BY created_at DESC, id DESC";
$stmt = mysqli_prepare($koneksi, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$admin_name = $_SESSION['nama'] ?? 'Clara Valerine';
$initials = strtoupper(substr($admin_name, 0, 2));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard — Reservations | Nemora Atelier</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-main: #fcf7f5;
      --bg-blush: #fff1ed;
      --surface: #ffffff;
      --maroon: #7d3f4d;
      --maroon-dark: #632f3b;
      --maroon-soft: rgba(125, 63, 77, 0.09);
      --text-main: #4a3b3e;
      --text-muted: #8a787c;
      --border: rgba(125, 63, 77, 0.14);
      --ok-bg: #e7f5ec;
      --ok-text: #257a48;
      --warn-bg: #fff4db;
      --warn-text: #a66b00;
      --info-bg: #eef2ff;
      --info-text: #3b5bdb;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg-main);
      color: var(--text-main);
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 248px;
      background: var(--surface);
      border-right: 1px solid var(--border);
      padding: 24px 18px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: sticky;
      top: 0;
      height: 100vh;
    }

    .brand-eyebrow {
      font-size: 10px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-muted);
      font-weight: 600;
    }

    .brand-name {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 24px;
      color: var(--maroon);
      margin-top: 4px;
    }

    .brand-sub {
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .branch-box {
      margin-top: 18px;
      background: var(--bg-blush);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 12px;
      font-size: 11px;
    }

    .branch-box strong { display: block; color: var(--text-main); margin-bottom: 2px; }
    .branch-box span { color: var(--text-muted); }

    .nav-group-title {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.1em;
      color: var(--text-muted);
      text-transform: uppercase;
      margin: 22px 0 8px 10px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 12px;
      border-radius: 12px;
      color: var(--text-main);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 4px;
      transition: 0.2s;
    }

    .nav-item:hover { background: var(--maroon-soft); }
    .nav-item.active {
      background: var(--bg-blush);
      color: var(--maroon);
      font-weight: 600;
      border: 1px solid var(--border);
    }

    .nav-pill {
      background: var(--maroon);
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
    }

    .profile-card {
      border-top: 1px solid var(--border);
      padding-top: 16px;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .profile-row { display: flex; align-items: center; gap: 10px; }
    .avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: var(--bg-blush); color: var(--maroon);
      display: grid; place-items: center; font-weight: 700; font-size: 12px;
      border: 1px solid var(--border);
    }

    .btn-outline {
      display: block;
      text-align: center;
      padding: 8px 12px;
      border-radius: 10px;
      border: 1px solid var(--border);
      color: var(--text-main);
      text-decoration: none;
      font-size: 12px;
      font-weight: 500;
      background: #fff;
    }

    .btn-outline:hover { background: var(--bg-blush); }

    /* Main Content */
    .main {
      flex: 1;
      padding: 28px 32px;
      max-width: 1320px;
    }

    .topbar {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 24px;
    }

    .page-title {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 30px;
      color: var(--maroon);
      line-height: 1.15;
    }

    .topbar-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .search-input, .filter-select {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 9px 14px;
      font-size: 12px;
      color: var(--text-main);
      font-family: inherit;
    }

    .btn-primary {
      background: var(--maroon);
      color: #fff;
      border: none;
      border-radius: 12px;
      padding: 10px 16px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
    }

    .btn-primary:hover { background: var(--maroon-dark); }

    /* KPI Cards */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }

    .kpi-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 18px;
    }

    .kpi-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .kpi-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--text-muted);
    }

    .kpi-tag {
      font-size: 10px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 999px;
      background: var(--bg-blush);
      color: var(--maroon);
    }

    .kpi-num {
      font-size: 28px;
      font-weight: 700;
      color: var(--text-main);
    }

    .kpi-sub {
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 6px;
    }

    /* Table Card */
    .panel {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 22px;
      margin-bottom: 22px;
    }

    .panel-header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
    }

    .panel-title {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 22px;
      color: var(--text-main);
    }

    .panel-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

    .tabs {
      display: flex;
      gap: 6px;
      background: var(--bg-blush);
      padding: 4px;
      border-radius: 999px;
    }

    .tab-link {
      text-decoration: none;
      font-size: 12px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 999px;
      color: var(--text-muted);
    }

    .tab-link.active {
      background: var(--maroon);
      color: #fff;
    }

    .table-wrap { overflow-x: auto; }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }

    th {
      text-align: left;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-muted);
      padding: 12px 14px;
      background: #fdf6f4;
      border-bottom: 1px solid var(--border);
    }

    td {
      padding: 14px;
      border-bottom: 1px solid rgba(125, 63, 77, 0.08);
      vertical-align: middle;
    }

    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
    }

    .badge.Pending { background: var(--warn-bg); color: var(--warn-text); }
    .badge.Confirmed { background: var(--ok-bg); color: var(--ok-text); }
    .badge.Completed { background: var(--info-bg); color: var(--info-text); }

    .status-form { display: flex; align-items: center; gap: 6px; }
    .status-select {
      padding: 5px 8px;
      border-radius: 8px;
      border: 1px solid var(--border);
      font-size: 11px;
      background: #fff;
    }

    .btn-sm {
      padding: 5px 10px;
      border-radius: 8px;
      border: none;
      font-size: 11px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-save { background: var(--maroon); color: #fff; }
    .btn-del { background: #ffe5e8; color: #b42318; }

    /* Bottom Two Cards */
    .bottom-grid {
      display: grid;
      grid-template-columns: 1.3fr 1fr;
      gap: 18px;
    }

    .fitting-item {
      background: #fdf7f5;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 12px 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 10px;
      font-size: 12px;
    }

    .time-chip {
      background: var(--maroon);
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      padding: 5px 9px;
      border-radius: 8px;
      margin-right: 10px;
    }

    .progress-bar {
      height: 7px;
      background: var(--bg-blush);
      border-radius: 999px;
      overflow: hidden;
      margin: 10px 0 14px;
    }

    .progress-fill {
      width: 80%;
      height: 100%;
      background: var(--maroon);
    }

    /* Modal */
    .modal-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.35);
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 50;
    }

    .modal-backdrop.open { display: flex; }

    .modal-box {
      background: #fff;
      border-radius: 20px;
      padding: 24px;
      max-width: 460px;
      width: 100%;
      border: 1px solid var(--border);
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 14px;
    }

    .full { grid-column: 1 / -1; }

    .form-grid input, .form-grid select {
      width: 100%;
      padding: 9px 12px;
      border-radius: 10px;
      border: 1px solid var(--border);
      font-size: 12px;
      font-family: inherit;
    }

    @media (max-width: 980px) {
      .kpi-grid { grid-template-columns: repeat(2, 1fr); }
      .bottom-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 760px) {
      body { flex-direction: column; }
      .sidebar { width: 100%; height: auto; position: static; }
      .kpi-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div>
      <div class="brand-eyebrow">Boutique Atelier</div>
      <div class="brand-name">Nemora Atelier</div>
      <div class="brand-sub">Rental Workspace &amp; Registry</div>

      <div class="branch-box">
        <strong>Kuningan</strong>
        <span>Season: Romantic Atelier '26</span>
      </div>

      <div class="nav-group-title">Management</div>
      <a href="index.php" class="nav-item"><span>Overview (Beranda)</span></a>
      <a href="admin-dashboard.php" class="nav-item active">
        <span>Reservations</span>
        <span class="nav-pill"><?= $counts['Pending'] ?> New</span>
      </a>
      <a href="index.php#collection" class="nav-item"><span>Dress Collection</span></a>
      <a href="admin-dashboard.php?status=Pending" class="nav-item"><span>Pending Queue</span></a>

      <div class="nav-group-title">Preferences</div>
      <a href="index.php#visit-atelier" class="nav-item"><span>Atelier Location</span></a>
    </div>

    <div class="profile-card">
      <div class="profile-row">
        <div class="avatar"><?= htmlspecialchars($initials) ?></div>
        <div>
          <div style="font-size: 12px; font-weight: 700;"><?= htmlspecialchars($admin_name) ?></div>
          <div style="font-size: 11px; color: var(--text-muted);">Atelier Manager</div>
        </div>
      </div>
      <a href="logout.php" class="btn-outline">Sign Out Workspace</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main">
    <div class="topbar">
      <div>
        <div style="font-size: 11px; color: var(--text-muted);">Atelier Management / Reservations</div>
        <h1 class="page-title">Admin Dashboard — Reservations</h1>
      </div>

      <form method="GET" class="topbar-actions">
        <input type="hidden" name="status" value="<?= htmlspecialchars($filter_status) ?>">
        <input type="text" name="q" value="<?= htmlspecialchars($search_q) ?>" placeholder="Search customer, dress, IG..." class="search-input">
        <button type="submit" class="btn-outline" style="padding: 9px 14px;">Cari</button>
        <button type="button" onclick="openModal()" class="btn-primary">+ Add Reservation</button>
      </form>
    </div>

    <!-- Summary Cards -->
    <section class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Total Reservations</span>
          <span class="kpi-tag">Database</span>
        </div>
        <div class="kpi-num"><?= $counts['All'] ?></div>
        <div class="kpi-sub">Tersimpan langsung di MySQL</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Pending Confirmation</span>
          <span class="kpi-tag" style="background: var(--warn-bg); color: var(--warn-text);">Action Required</span>
        </div>
        <div class="kpi-num"><?= $counts['Pending'] ?></div>
        <div class="kpi-sub">Menunggu konfirmasi jadwal &amp; deposit</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Confirmed Rentals</span>
          <span class="kpi-tag" style="background: var(--ok-bg); color: var(--ok-text);">Approved</span>
        </div>
        <div class="kpi-num"><?= $counts['Confirmed'] ?></div>
        <div class="kpi-sub">Siap fitting &amp; pengiriman gaun</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-top">
          <span class="kpi-label">Completed</span>
          <span class="kpi-tag" style="background: var(--info-bg); color: var(--info-text);">Returned</span>
        </div>
        <div class="kpi-num"><?= $counts['Completed'] ?></div>
        <div class="kpi-sub">Selesai sewa &amp; masuk care log</div>
      </div>
    </section>

    <!-- Reservations Table -->
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2 class="panel-title">Recent Reservations Registry</h2>
          <p class="panel-sub">Curated client booking requests, wardrobe tracking, and fitting dates.</p>
        </div>

        <div class="tabs">
          <?php foreach (['All', 'Pending', 'Confirmed', 'Completed'] as $st): ?>
            <?php
              $url = "admin-dashboard.php?status=" . urlencode($st);
              if ($search_q !== '') $url .= "&q=" . urlencode($search_q);
            ?>
            <a href="<?= $url ?>" class="tab-link <?= $filter_status === $st ? 'active' : '' ?>">
              <?= $st ?> (<?= $counts[$st] ?>)
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Customer Name</th>
              <th>Instagram / Contact</th>
              <th>Dress Piece</th>
              <th>Rental Period</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
              <tr>
                <td colspan="7" style="text-align: center; padding: 28px; color: var(--text-muted);">
                  Belum ada data reservasi yang cocok.
                </td>
              </tr>
            <?php else: ?>
              <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td>#<?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
                  <td>
                    <strong><?= htmlspecialchars($row['customer_name']) ?></strong><br>
                    <span style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($row['client_tag']) ?></span>
                  </td>
                  <td>
                    <div style="font-size: 12px;"><?= htmlspecialchars($row['instagram']) ?></div>
                    <div style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($row['phone']) ?></div>
                  </td>
                  <td>
                    <strong><?= htmlspecialchars($row['dress_piece']) ?></strong><br>
                    <span style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($row['dress_meta']) ?></span>
                  </td>
                  <td>
                    <div style="font-size: 12px; font-weight: 600;">
                      <?= htmlspecialchars($row['rental_start']) ?> — <?= htmlspecialchars($row['rental_end']) ?>
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted);"><?= htmlspecialchars($row['rental_note']) ?></div>
                  </td>
                  <td>
                    <span class="badge <?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
                  </td>
                  <td>
                    <form method="POST" class="status-form">
                      <input type="hidden" name="action" value="update_status">
                      <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                      <select name="status" class="status-select">
                        <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Confirmed" <?= $row['status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        <option value="Completed" <?= $row['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                      </select>
                      <button type="submit" class="btn-sm btn-save">Simpan</button>
                      <a href="admin-dashboard.php?delete=<?= (int) $row['id'] ?>" onclick="return confirm('Hapus reservasi ini?')" class="btn-sm btn-del">Hapus</a>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Bottom Fitting & Care Log -->
    <section class="bottom-grid">
      <div class="panel" style="margin-bottom: 0;">
        <h3 class="panel-title" style="font-size: 19px;">Atelier Private Fitting Queue Today</h3>
        <div class="fitting-item">
          <div><span class="time-chip">11:00 AM</span> <strong>Sabrina Anggraini</strong> • Prewedding Dress Selection</div>
          <span class="badge Confirmed">Checked In</span>
        </div>
        <div class="fitting-item">
          <div><span class="time-chip" style="background: var(--bg-blush); color: var(--maroon);">02:30 PM</span> <strong>Nadine &amp; 3 Bridesmaids</strong> • Garden Soirée Gowns</div>
          <span class="badge Pending">Upcoming</span>
        </div>
      </div>

      <div class="panel" style="margin-bottom: 0;">
        <h3 class="panel-title" style="font-size: 19px;">Laundry &amp; Care Log</h3>
        <p class="panel-sub" style="margin-top: 8px;">Dry-Cleaning Partner: <strong>Étoile Eco Laundry</strong></p>
        <div class="progress-bar"><div class="progress-fill"></div></div>
        <p class="panel-sub">Batch Readiness: <strong>80% Ready</strong> • Inspection Passed Rate: <strong>99.4%</strong></p>
      </div>
    </section>
  </main>

  <!-- Modal Add Reservation -->
  <div id="addModal" class="modal-backdrop">
    <div class="modal-box">
      <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="panel-title" style="font-size: 20px;">Add New Reservation</h3>
        <button type="button" onclick="closeModal()" style="background: none; border: none; font-size: 18px; cursor: pointer;">&times;</button>
      </div>

      <form method="POST" class="form-grid">
        <input type="hidden" name="action" value="add_reservation">
        <div>
          <label style="font-size: 11px; font-weight: 600;">Customer Name</label>
          <input type="text" name="customer_name" required placeholder="Nama Pemesan">
        </div>
        <div>
          <label style="font-size: 11px; font-weight: 600;">Instagram</label>
          <input type="text" name="instagram" required placeholder="@username">
        </div>
        <div class="full">
          <label style="font-size: 11px; font-weight: 600;">Dress Piece</label>
          <select name="dress_piece" required>
            <option value="Peony Bloom Slip">Peony Bloom Slip</option>
            <option value="Meadow Sage Long Dress">Meadow Sage Long Dress</option>
            <option value="Lace Blouse Soft">Lace Blouse Soft</option>
            <option value="Ethereal Pleated Skirt">Ethereal Pleated Skirt</option>
          </select>
        </div>
        <div>
          <label style="font-size: 11px; font-weight: 600;">Rental Start</label>
          <input type="date" name="rental_start" required>
        </div>
        <div>
          <label style="font-size: 11px; font-weight: 600;">Rental End</label>
          <input type="date" name="rental_end" required>
        </div>
        <div>
          <label style="font-size: 11px; font-weight: 600;">Phone / WA</label>
          <input type="text" name="phone" placeholder="+62 812...">
        </div>
        <div>
          <label style="font-size: 11px; font-weight: 600;">Status</label>
          <select name="status">
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Completed">Completed</option>
          </select>
        </div>
        <div class="full">
          <label style="font-size: 11px; font-weight: 600;">Notes</label>
          <input type="text" name="rental_note" placeholder="Contoh: Atelier Fitting / 3 Days">
        </div>
        <div class="full" style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 6px;">
          <button type="button" onclick="closeModal()" class="btn-outline">Batal</button>
          <button type="submit" class="btn-primary">Simpan ke Database</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('addModal').classList.add('open');
    }
    function closeModal() {
      document.getElementById('addModal').classList.remove('open');
    }
  </script>
</body>
</html>