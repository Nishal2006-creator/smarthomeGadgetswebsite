<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$reports = [];
$from_db = false;

// Try DB table
$res = @mysqli_query($conn, "SELECT * FROM damage_reports ORDER BY created_at DESC");
if($res && mysqli_num_rows($res) > 0){
    $from_db = true;
    while($r = mysqli_fetch_assoc($res)) $reports[] = $r;
} else {
    // Fallback to JSON file
    $jsonFile = __DIR__ . '/data/damage_reports.json';
    if(file_exists($jsonFile)){
        $txt = file_get_contents($jsonFile);
        $arr = json_decode($txt, true);
        if(is_array($arr)) $reports = array_reverse($arr);
    }
}

// Handle CSV export
if(isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="damage_reports_'.date('Y-m-d_H-i-s').'.csv"');
    
    $fp = fopen('php://output', 'w');
    fputcsv($fp, ['ID', 'Order ID', 'Item ID', 'Customer Name', 'Email', 'Phone', 'Severity', 'Description', 'Created At']);
    
    foreach($reports as $r) {
        fputcsv($fp, [
            $r['id'] ?? '',
            $r['order_id'] ?? '',
            $r['item_id'] ?? '',
            $r['customer_name'] ?? '',
            $r['customer_email'] ?? '',
            $r['phone'] ?? '',
            $r['severity'] ?? '',
            $r['description'] ?? '',
            $r['created_at'] ?? ''
        ]);
    }
    
    fclose($fp);
    exit();
}

// Count by severity
$severity_counts = ['low' => 0, 'medium' => 0, 'high' => 0, 'critical' => 0];
foreach($reports as $r){
    $sev = strtolower($r['severity'] ?? 'medium');
    if(in_array($sev, ['low','medium','high','critical'])) $severity_counts[$sev]++;
}

function h($s){ return htmlspecialchars($s); }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin - Damage Reports</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
.admin-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: var(--spacing-xl);
}

.admin-header {
  text-align: center;
  margin-bottom: var(--spacing-xxl);
  padding: var(--spacing-xxl) 0;
  background: var(--bg-glass);
  border-radius: var(--radius-xl);
  border: 1px solid var(--border-primary);
  backdrop-filter: blur(10px);
}

.admin-header h1 {
  font-size: 3em;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: var(--spacing-sm);
  font-weight: 800;
}

.admin-header p {
  color: var(--text-secondary);
  font-size: 1.1em;
  font-weight: 300;
}

.report-badge {
  display: inline-block;
  background: #00d4ff;
  color: #001;
  padding: 0.4rem 0.8rem;
  border-radius: 6px;
  font-weight: 600;
  margin: 0.5rem;
}

.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: var(--spacing-lg);
  margin: var(--spacing-xl) 0;
}

.stat-card-mini {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-lg);
  padding: var(--spacing-lg);
  text-align: center;
  transition: all var(--transition-normal);
}

.stat-card-mini:hover {
  transform: translateY(-3px);
  border-color: var(--primary-cyan);
}

.stat-card-mini.low { border-left: 4px solid #00ff00; }
.stat-card-mini.medium { border-left: 4px solid #ffff00; }
.stat-card-mini.high { border-left: 4px solid #ff8800; }
.stat-card-mini.critical { border-left: 4px solid #ff0000; }

.stat-card-mini h3 {
  font-size: 2.2em;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin: 0.5rem 0;
}

.stat-card-mini p {
  color: var(--text-secondary);
  font-weight: 500;
}

.filter-section {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-xl);
  padding: var(--spacing-lg);
  margin: var(--spacing-xl) 0;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--spacing-lg);
}

.filter-section input,
.filter-section select {
  background: var(--bg-glass);
  border: 1px solid var(--border-primary);
  color: var(--text-primary);
  padding: var(--spacing-md);
  border-radius: var(--radius-lg);
  font-family: inherit;
  font-size: 0.95em;
}

.filter-section input::placeholder {
  color: var(--text-secondary);
}

.filter-section button {
  background: var(--gradient-primary);
  color: var(--bg-primary);
  border: none;
  padding: var(--spacing-md) var(--spacing-lg);
  border-radius: var(--radius-lg);
  cursor: pointer;
  font-weight: 600;
  transition: all var(--transition-normal);
}

.filter-section button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px var(--shadow-cyan);
}

.table {
  width: 100%;
  border-collapse: collapse;
  background: var(--bg-glass);
  border-radius: var(--radius-lg);
  overflow: hidden;
  margin-top: var(--spacing-lg);
}

.table th {
  background: var(--gradient-primary);
  color: var(--bg-primary);
  padding: 0.8rem;
  border-bottom: 2px solid var(--border-primary);
  text-align: left;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.9em;
}

.table td {
  padding: 0.8rem;
  border-bottom: 1px solid var(--border-primary);
  color: var(--text-primary);
}

.table tr:hover {
  background: rgba(0, 255, 255, 0.05);
}

.table tr:last-child td {
  border-bottom: none;
}

.severity-badge {
  display: inline-block;
  padding: 0.3rem 0.6rem;
  border-radius: 4px;
  font-weight: 600;
  font-size: 0.9em;
  text-transform: uppercase;
}

.severity-low { background: rgba(0, 255, 0, 0.2); color: #00ff00; }
.severity-medium { background: rgba(255, 255, 0, 0.2); color: #ffff00; }
.severity-high { background: rgba(255, 136, 0, 0.2); color: #ff8800; }
.severity-critical { background: rgba(255, 0, 0, 0.2); color: #ff0000; }

.action-btns {
  display: flex;
  gap: var(--spacing-md);
  align-items: center;
}

.action-btns a, .action-btns button {
  background: var(--gradient-secondary);
  color: var(--bg-primary);
  border: none;
  padding: var(--spacing-sm) var(--spacing-lg);
  border-radius: var(--radius-lg);
  cursor: pointer;
  font-weight: 600;
  text-decoration: none;
  transition: all var(--transition-normal);
  font-size: 0.9em;
}

.action-btns a:hover, .action-btns button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px var(--shadow-magenta);
}

.no-results {
  text-align: center;
  padding: var(--spacing-xxl);
  color: var(--text-secondary);
  font-size: 1.2em;
}

.logout-btn {
  position: fixed;
  top: var(--spacing-xl);
  right: var(--spacing-xl);
  background: var(--gradient-secondary);
  color: var(--bg-primary);
  border: none;
  padding: var(--spacing-sm) var(--spacing-lg);
  border-radius: var(--radius-full);
  font-weight: 700;
  cursor: pointer;
  transition: all var(--transition-normal);
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.9em;
  box-shadow: 0 8px 25px var(--shadow-magenta);
}

.logout-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px var(--shadow-magenta);
}

.logout-btn i {
  margin-right: var(--spacing-xs);
}

@media (max-width: 768px) {
  .admin-container { padding: var(--spacing-md); }
  .admin-header h1 { font-size: 2.2em; }
  .filter-section { grid-template-columns: 1fr; }
  .table { font-size: 0.9em; }
  .table th, .table td { padding: var(--spacing-sm); }
  .logout-btn { position: static; margin-bottom: var(--spacing-lg); width: 100%; }
}
</style>
</head>
<body>
<div class="admin-container">
  <div class="admin-header">
    <h1><i class="fas fa-exclamation-triangle"></i> Damage Reports</h1>
    <p>Customer damage claims and product issue reports</p>
  </div>

  <div class="action-btns">
    <a href="admin.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <a href="admin-reports.php?export=csv"><i class="fas fa-download"></i> Export CSV</a>
    <span class="report-badge">Source: <?= $from_db ? '🗄️ Database' : '📄 JSON File' ?></span>
    <span class="report-badge">Total: <strong><?= count($reports) ?></strong></span>
  </div>

  <?php if(!empty($reports)){ ?>
    <div class="stat-grid">
      <div class="stat-card-mini low">
        <i class="fas fa-circle" style="color: #00ff00;"></i>
        <h3><?= $severity_counts['low'] ?></h3>
        <p>Low Severity</p>
      </div>
      <div class="stat-card-mini medium">
        <i class="fas fa-circle" style="color: #ffff00;"></i>
        <h3><?= $severity_counts['medium'] ?></h3>
        <p>Medium Severity</p>
      </div>
      <div class="stat-card-mini high">
        <i class="fas fa-circle" style="color: #ff8800;"></i>
        <h3><?= $severity_counts['high'] ?></h3>
        <p>High Severity</p>
      </div>
      <div class="stat-card-mini critical">
        <i class="fas fa-circle" style="color: #ff0000;"></i>
        <h3><?= $severity_counts['critical'] ?></h3>
        <p>Critical Severity</p>
      </div>
    </div>

    <div class="filter-section">
      <input type="text" id="searchInput" placeholder="Search by email, name, or order ID...">
      <select id="severityFilter">
        <option value="">-- All Severity Levels --</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        <option value="critical">Critical</option>
      </select>
      <button onclick="resetFilters()"><i class="fas fa-redo"></i> Reset Filters</button>
    </div>

    <table class="table" id="reportsTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Customer Name</th>
          <th>Email</th>
          <th>Order ID</th>
          <th>Item ID</th>
          <th>Severity</th>
          <th>Description</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody id="reportsBody">
        <?php foreach($reports as $i => $r){ ?>
          <tr class="report-row" data-search="<?= h(($r['customer_email'] ?? '') . ' ' . ($r['customer_name'] ?? '') . ' ' . ($r['order_id'] ?? '')) ?>" data-severity="<?= strtolower($r['severity'] ?? 'medium') ?>">
            <td><?= h($r['id'] ?? $i) ?></td>
            <td><?= h($r['customer_name'] ?? 'N/A') ?></td>
            <td><?= h($r['customer_email'] ?? 'N/A') ?></td>
            <td><?= h($r['order_id'] ?? 'N/A') ?></td>
            <td><?= h($r['item_id'] ?? 'N/A') ?></td>
            <td><span class="severity-badge severity-<?= strtolower($r['severity'] ?? 'medium') ?>"><?= h($r['severity'] ?? 'Medium') ?></span></td>
            <td><?= h(substr($r['description'] ?? '', 0, 60)) ?><?= strlen($r['description'] ?? '') > 60 ? '...' : '' ?></td>
            <td><?= isset($r['created_at']) ? date('M j, Y H:i', strtotime($r['created_at'])) : 'N/A' ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <p style="text-align: center; margin-top: var(--spacing-lg); color: var(--text-secondary);" id="recordCount">Showing <?= count($reports) ?> reports</p>

    <script>
      function filterTable(){
        const search = document.getElementById('searchInput').value.toLowerCase();
        const severity = document.getElementById('severityFilter').value.toLowerCase();
        const rows = document.querySelectorAll('.report-row');
        let visible = 0;

        rows.forEach(row => {
          const searchText = row.dataset.search.toLowerCase();
          const rowSeverity = row.dataset.severity.toLowerCase();
          
          const matchSearch = !search || searchText.includes(search);
          const matchSeverity = !severity || rowSeverity === severity;
          
          if(matchSearch && matchSeverity){
            row.style.display = '';
            visible++;
          } else {
            row.style.display = 'none';
          }
        });

        document.getElementById('recordCount').textContent = visible > 0 
          ? `Showing ${visible} of ${rows.length} reports` 
          : 'No reports match your filters';
      }

      function resetFilters(){
        document.getElementById('searchInput').value = '';
        document.getElementById('severityFilter').value = '';
        filterTable();
      }

      document.getElementById('searchInput').addEventListener('keyup', filterTable);
      document.getElementById('severityFilter').addEventListener('change', filterTable);
    </script>

  <?php } else { ?>
    <div class="no-results">
      <i class="fas fa-inbox" style="font-size: 3em; color: var(--text-secondary);"></i>
      <p>No damage reports found.</p>
    </div>
  <?php } ?>

</div>

<button class="logout-btn" onclick="window.location.href='logout.php'">
  <i class="fas fa-sign-out-alt"></i> Logout
</button>
</body>
</html>
