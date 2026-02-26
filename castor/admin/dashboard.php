<?php
// admin/dashboard.php — Castor Retreat Booking Admin Panel
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../db.php';
$pdo = getDB();

// ── Handle DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = :id");
    $stmt->execute([':id' => (int)$_POST['delete_id']]);
    header('Location: dashboard.php?msg=deleted');
    exit;
}

// ── FILTERS
$search = trim($_GET['search'] ?? '');
$hotel  = trim($_GET['hotel']  ?? '');
$from   = trim($_GET['from']   ?? '');
$to     = trim($_GET['to']     ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 15;
$offset = ($page - 1) * $limit;

$where  = [];
$params = [];

if ($search) {
    $where[]         = '(full_name LIKE :s OR email LIKE :s2 OR phone LIKE :s3)';
    $params[':s']    = "%$search%";
    $params[':s2']   = "%$search%";
    $params[':s3']   = "%$search%";
}
if ($hotel) {
    $where[]         = 'hotel LIKE :h';
    $params[':h']    = "%$hotel%";
}
if ($from) {
    $where[]         = 'checkin >= :from';
    $params[':from'] = $from;
}
if ($to) {
    $where[]         = 'checkout <= :to';
    $params[':to']   = $to;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings $whereSQL");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $limit);

// Fetch bookings
$listStmt = $pdo->prepare("
    SELECT * FROM bookings $whereSQL
    ORDER BY created_at DESC
    LIMIT :lim OFFSET :off
");
foreach ($params as $k => $v) { $listStmt->bindValue($k, $v); }
$listStmt->bindValue(':lim', $limit, PDO::PARAM_INT);
$listStmt->bindValue(':off', $offset, PDO::PARAM_INT);
$listStmt->execute();
$bookings = $listStmt->fetchAll();

// Stats
$statsStmt = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) AS today,
        SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) AS week,
        SUM(rooms) AS total_rooms
    FROM bookings
");
$stats = $statsStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Castor Retreat</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --green:      #01442e;
      --green-dark: #012e1f;
      --gold:       #c9a96e;
      --sidebar-w: 260px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f2f5;
      color: #333;
    }

    /* ── SIDEBAR */
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: var(--sidebar-w);
      height: 100vh;
      background: var(--green-dark);
      display: flex;
      flex-direction: column;
      z-index: 100;
      overflow-y: auto;
    }
    .sidebar-logo {
      padding: 28px 24px 20px;
      border-bottom: 1px solid rgba(201,169,110,0.15);
    }
    .sidebar-logo img { height: 44px; }
    .sidebar-nav { flex: 1; padding: 20px 0; }
    .sidebar-nav a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 24px;
      color: rgba(255,255,255,0.6);
      text-decoration: none;
      font-size: 0.82rem;
      letter-spacing: 0.5px;
      transition: all 0.2s;
      border-left: 3px solid transparent;
    }
    .sidebar-nav a:hover,
    .sidebar-nav a.active {
      color: #fff;
      background: rgba(255,255,255,0.05);
      border-left-color: var(--gold);
    }
    .sidebar-nav a i { width: 16px; color: var(--gold); font-size: 0.85rem; }
    .sidebar-section-label {
      font-size: 0.62rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.25);
      padding: 16px 24px 8px;
    }
    .sidebar-footer {
      padding: 20px 24px;
      border-top: 1px solid rgba(255,255,255,0.06);
    }
    .sidebar-user {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
    }
    .sidebar-avatar {
      width: 36px; height: 36px;
      background: var(--gold);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.9rem;
      color: #fff;
      font-weight: 600;
      flex-shrink: 0;
    }
    .sidebar-username { font-size: 0.8rem; color: #fff; font-weight: 500; }
    .sidebar-role { font-size: 0.65rem; color: var(--gold); letter-spacing: 1px; text-transform: uppercase; }
    .sidebar-logout {
      display: flex;
      align-items: center;
      gap: 8px;
      color: rgba(255,255,255,0.4);
      text-decoration: none;
      font-size: 0.75rem;
      transition: color 0.2s;
    }
    .sidebar-logout:hover { color: #c0392b; }

    /* ── MAIN CONTENT */
    .main-content {
      margin-left: var(--sidebar-w);
      min-height: 100vh;
    }

    /* ── TOP BAR */
    .topbar {
      background: #fff;
      padding: 0 32px;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .topbar-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--green);
    }
    .topbar-meta {
      font-size: 0.72rem;
      color: #999;
    }
    .topbar-right { display: flex; align-items: center; gap: 20px; }
    .topbar-time {
      font-size: 0.72rem;
      color: #999;
      font-weight: 500;
    }

    /* ── PAGE BODY */
    .page-body { padding: 28px 32px; }

    /* ── STATS CARDS */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 28px;
    }
    .stat-card {
      background: #fff;
      padding: 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      display: flex;
      align-items: center;
      gap: 16px;
    }
    .stat-icon {
      width: 52px; height: 52px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      flex-shrink: 0;
    }
    .stat-icon.green { background: rgba(1,68,46,0.1); color: var(--green); }
    .stat-icon.gold  { background: rgba(201,169,110,0.15); color: var(--gold); }
    .stat-icon.blue  { background: rgba(52,152,219,0.1); color: #3498db; }
    .stat-icon.red   { background: rgba(231,76,60,0.1); color: #e74c3c; }
    .stat-num {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      color: var(--green);
      line-height: 1;
      margin-bottom: 2px;
    }
    .stat-label {
      font-size: 0.68rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: #999;
    }

    /* ── FILTERS */
    .filter-card {
      background: #fff;
      padding: 20px 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      margin-bottom: 20px;
    }
    .filter-input {
      border: 1px solid #e5e5e5;
      border-radius: 4px;
      padding: 8px 14px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.8rem;
      color: #333;
      outline: none;
      transition: border-color 0.2s;
      height: 38px;
    }
    .filter-input:focus { border-color: var(--gold); }
    .btn-filter {
      background: var(--green);
      color: #fff;
      border: none;
      padding: 8px 20px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.78rem;
      letter-spacing: 1px;
      text-transform: uppercase;
      cursor: pointer;
      height: 38px;
      transition: background 0.2s;
    }
    .btn-filter:hover { background: var(--green-dark); }
    .btn-clear {
      background: transparent;
      color: #aaa;
      border: 1px solid #e5e5e5;
      padding: 8px 16px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.78rem;
      cursor: pointer;
      height: 38px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }
    .btn-clear:hover { border-color: #ccc; color: #666; }

    /* ── TABLE */
    .table-card {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .table-head {
      padding: 18px 24px;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .table-head-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      color: var(--green);
    }
    .table-count {
      font-size: 0.72rem;
      color: #aaa;
      letter-spacing: 1px;
    }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      background: var(--green);
      color: rgba(255,255,255,0.85);
      font-size: 0.65rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 500;
      padding: 12px 16px;
      white-space: nowrap;
    }
    tbody tr { border-bottom: 1px solid #f5f5f5; transition: background 0.15s; }
    tbody tr:hover { background: rgba(201,169,110,0.04); }
    tbody td {
      padding: 14px 16px;
      font-size: 0.82rem;
      color: #444;
      vertical-align: top;
    }
    .td-name { font-weight: 500; color: var(--green); }
    .td-hotel { font-size: 0.75rem; max-width: 180px; line-height: 1.4; }
    .td-room { font-size: 0.75rem; color: var(--gold); }
    .td-date { white-space: nowrap; font-size: 0.78rem; }
    .td-nights {
      display: inline-block;
      background: rgba(1,68,46,0.08);
      color: var(--green);
      padding: 2px 8px;
      font-size: 0.68rem;
      letter-spacing: 0.5px;
    }
    .td-meta { font-size: 0.72rem; color: #888; }
    .btn-delete {
      background: none;
      border: 1px solid rgba(192,57,43,0.2);
      color: #c0392b;
      padding: 4px 10px;
      font-size: 0.68rem;
      cursor: pointer;
      transition: all 0.2s;
      font-family: 'Poppins', sans-serif;
    }
    .btn-delete:hover { background: #c0392b; color: #fff; border-color: #c0392b; }

    /* ── NO RESULTS */
    .no-results {
      text-align: center;
      padding: 60px 20px;
      color: #aaa;
    }
    .no-results i { font-size: 2.5rem; color: #ddd; margin-bottom: 16px; display: block; }

    /* ── PAGINATION */
    .pagination-wrap {
      padding: 20px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-top: 1px solid #f0f0f0;
    }
    .pagination-info { font-size: 0.75rem; color: #aaa; }
    .pagination { display: flex; gap: 6px; margin: 0; }
    .page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 34px; height: 34px;
      border: 1px solid #e5e5e5;
      color: #555;
      text-decoration: none;
      font-size: 0.8rem;
      transition: all 0.2s;
    }
    .page-link:hover { border-color: var(--green); color: var(--green); }
    .page-link.active { background: var(--green); color: #fff; border-color: var(--green); }

    /* ── FLASH MSG */
    .flash-msg {
      padding: 12px 20px;
      margin-bottom: 20px;
      font-size: 0.82rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .flash-msg.success { background: rgba(1,68,46,0.08); border-left: 4px solid var(--green); color: var(--green); }

    /* ── RESPONSIVE */
    @media (max-width: 1200px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
      .sidebar.open { transform: translateX(0); }
      .main-content { margin-left: 0; }
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .page-body { padding: 16px; }
      table { min-width: 900px; }
      .table-card { overflow-x: auto; }
    }
  </style>
</head>
<body>

<!-- ══════════════════════════════════════════════════
     SIDEBAR
══════════════════════════════════════════════════ -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <img src="https://www.castorretreat.com/images/logo-white.png" alt="Castor Retreat">
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="active">
      <i class="fas fa-th-large"></i> Dashboard
    </a>
    <a href="dashboard.php">
      <i class="fas fa-calendar-check"></i> All Bookings
    </a>

    <div class="sidebar-section-label">Hotels</div>
    <a href="dashboard.php?hotel=Siliguri">
      <i class="fas fa-hotel"></i> Siliguri Property
    </a>
    <a href="dashboard.php?hotel=Bagdogra">
      <i class="fas fa-hotel"></i> Bagdogra Property
    </a>
    <a href="dashboard.php?hotel=Gangtok">
      <i class="fas fa-hotel"></i> Gangtok Property
    </a>

    <div class="sidebar-section-label">Website</div>
    <a href="../index.html" target="_blank">
      <i class="fas fa-globe"></i> View Website
    </a>
    <a href="../booking.php" target="_blank">
      <i class="fas fa-external-link-alt"></i> Booking Page
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
      <div>
        <div class="sidebar-username"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
        <div class="sidebar-role">Administrator</div>
      </div>
    </div>
    <a href="logout.php" class="sidebar-logout">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</aside>


<!-- ══════════════════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════════════════ -->
<div class="main-content">

  <!-- Top Bar -->
  <div class="topbar">
    <div>
      <div class="topbar-title">Booking Dashboard</div>
      <div class="topbar-meta">Castor Retreat · Reservation Management</div>
    </div>
    <div class="topbar-right">
      <span class="topbar-time" id="liveTime"></span>
      <a href="../booking.php" target="_blank" style="font-size:0.75rem; color:var(--green); text-decoration:none; border:1px solid var(--green); padding:7px 16px;">
        <i class="fas fa-plus me-1"></i> New Booking
      </a>
    </div>
  </div>

  <!-- Page Body -->
  <div class="page-body">

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="flash-msg success"><i class="fas fa-check-circle"></i> Booking deleted successfully.</div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-calendar-check"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['total'] ?? 0) ?></div>
          <div class="stat-label">Total Enquiries</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-star"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['today'] ?? 0) ?></div>
          <div class="stat-label">Today's Bookings</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-chart-bar"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['week'] ?? 0) ?></div>
          <div class="stat-label">This Week</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-bed"></i></div>
        <div>
          <div class="stat-num"><?= number_format($stats['total_rooms'] ?? 0) ?></div>
          <div class="stat-label">Rooms Requested</div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <div class="filter-card">
      <form method="GET" action="" id="filterForm">
        <div class="d-flex flex-wrap gap-3 align-items-end">
          <div>
            <div style="font-size:0.65rem; letter-spacing:1.5px; text-transform:uppercase; color:#aaa; margin-bottom:5px;">Search Guest</div>
            <input type="text" name="search" class="filter-input" placeholder="Name, email or phone..."
                   value="<?= htmlspecialchars($search) ?>" style="width:220px;">
          </div>
          <div>
            <div style="font-size:0.65rem; letter-spacing:1.5px; text-transform:uppercase; color:#aaa; margin-bottom:5px;">Hotel</div>
            <select name="hotel" class="filter-input" style="width:180px;">
              <option value="">All Hotels</option>
              <option value="Siliguri"  <?= $hotel === 'Siliguri'  ? 'selected' : '' ?>>Siliguri</option>
              <option value="Bagdogra"  <?= $hotel === 'Bagdogra'  ? 'selected' : '' ?>>Bagdogra</option>
              <option value="Gangtok"   <?= $hotel === 'Gangtok'   ? 'selected' : '' ?>>Gangtok</option>
            </select>
          </div>
          <div>
            <div style="font-size:0.65rem; letter-spacing:1.5px; text-transform:uppercase; color:#aaa; margin-bottom:5px;">Check-In From</div>
            <input type="date" name="from" class="filter-input" value="<?= htmlspecialchars($from) ?>">
          </div>
          <div>
            <div style="font-size:0.65rem; letter-spacing:1.5px; text-transform:uppercase; color:#aaa; margin-bottom:5px;">Check-Out To</div>
            <input type="date" name="to" class="filter-input" value="<?= htmlspecialchars($to) ?>">
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn-filter"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="dashboard.php" class="btn-clear"><i class="fas fa-times me-1"></i>Clear</a>
          </div>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-card">
      <div class="table-head">
        <span class="table-head-title">Reservation Enquiries</span>
        <span class="table-count"><?= $total ?> record<?= $total !== 1 ? 's' : '' ?> found</span>
      </div>

      <?php if (empty($bookings)): ?>
      <div class="no-results">
        <i class="fas fa-inbox"></i>
        <p style="font-size:0.9rem; font-weight:500;">No bookings found</p>
        <p style="font-size:0.78rem; color:#ccc;">Try adjusting your filters or add a new booking.</p>
      </div>
      <?php else: ?>
      <div style="overflow-x:auto;">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Guest</th>
            <th>Hotel</th>
            <th>Room</th>
            <th>Rooms / Guests</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Nights</th>
            <th>Submitted</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
          <?php
            $ci = new DateTime($b['checkin']);
            $co = new DateTime($b['checkout']);
            $nights = $ci->diff($co)->days;
            $ref = 'CR-' . str_pad($b['id'], 5, '0', STR_PAD_LEFT);
          ?>
          <tr>
            <td>
              <div style="font-size:0.68rem; color:var(--gold); font-weight:600;"><?= $ref ?></div>
            </td>
            <td>
              <div class="td-name"><?= htmlspecialchars($b['full_name']) ?></div>
              <div class="td-meta"><?= htmlspecialchars($b['email']) ?></div>
              <div class="td-meta"><?= htmlspecialchars($b['phone']) ?></div>
            </td>
            <td><div class="td-hotel"><?= htmlspecialchars($b['hotel']) ?></div></td>
            <td><div class="td-room"><?= htmlspecialchars($b['room']) ?></div></td>
            <td>
              <div class="td-meta">
                <?= $b['rooms'] ?> room<?= $b['rooms'] > 1 ? 's' : '' ?><br>
                <?= $b['adults'] ?> adult<?= $b['adults'] > 1 ? 's' : '' ?>
                <?= $b['children'] > 0 ? ', ' . $b['children'] . ' child' . ($b['children'] > 1 ? 'ren' : '') : '' ?>
              </div>
            </td>
            <td class="td-date"><?= $ci->format('d M Y') ?></td>
            <td class="td-date"><?= $co->format('d M Y') ?></td>
            <td><span class="td-nights"><?= $nights ?>N</span></td>
            <td>
              <div class="td-meta"><?= (new DateTime($b['created_at']))->format('d M Y') ?></div>
              <div class="td-meta"><?= (new DateTime($b['created_at']))->format('H:i') ?></div>
            </td>
            <td>
              <form method="POST" onsubmit="return confirm('Delete booking <?= $ref ?>? This cannot be undone.')">
                <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                <button type="submit" class="btn-delete"><i class="fas fa-trash me-1"></i>Delete</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>

      <!-- Pagination -->
      <div class="pagination-wrap">
        <div class="pagination-info">
          Showing <?= min($offset+1, $total) ?>–<?= min($offset+$limit, $total) ?> of <?= $total ?> results
        </div>
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php
          $q = $_GET;
          for ($p = 1; $p <= $totalPages; $p++):
            $q['page'] = $p;
            $url = '?' . http_build_query($q);
          ?>
          <a href="<?= $url ?>" class="page-link <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
          <?php endfor; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- /page-body -->
</div><!-- /main-content -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function tick() {
  document.getElementById('liveTime').textContent =
    new Date().toLocaleTimeString('en-IN', { hour12: true, hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(tick, 1000); tick();
</script>
</body>
</html>
