<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");

// Fetch damage reports from DB or JSON
$damage_reports = [];
$damage_count = 0;
$res = @mysqli_query($conn, "SELECT * FROM damage_reports ORDER BY created_at DESC LIMIT 5");
if($res && mysqli_num_rows($res) > 0){
    while($r = mysqli_fetch_assoc($res)) $damage_reports[] = $r;
    $damage_count = @mysqli_num_rows(@mysqli_query($conn, "SELECT COUNT(*) as cnt FROM damage_reports"))[0] ?? 0;
} else {
    $jsonFile = __DIR__ . '/data/damage_reports.json';
    if(file_exists($jsonFile)){
        $txt = file_get_contents($jsonFile);
        $arr = json_decode($txt, true);
        if(is_array($arr)) {
            $damage_reports = array_slice(array_reverse($arr), 0, 5);
            $damage_count = count($arr);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - NSP Gadgets</title>
<link rel="stylesheet" href="css/styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
/* Admin Dashboard Styles */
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

.admin-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--spacing-xl);
  margin-bottom: var(--spacing-xxl);
}

.stat-card {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-xl);
  padding: var(--spacing-xl);
  text-align: center;
  transition: all var(--transition-normal);
  backdrop-filter: blur(10px);
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px var(--shadow-cyan);
  border-color: var(--primary-cyan);
}

.stat-card i {
  font-size: 2.5em;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: var(--spacing-sm);
}

.stat-card h3 {
  font-size: 2em;
  font-weight: 800;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: var(--spacing-xs);
}

.stat-card p {
  color: var(--text-secondary);
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.9em;
}

.orders-section {
  background: var(--bg-card);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-xl);
  padding: var(--spacing-xl);
  backdrop-filter: blur(10px);
}

.orders-section h2 {
  font-size: 2.2em;
  background: var(--gradient-primary);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: var(--spacing-xl);
  font-weight: 700;
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: var(--spacing-lg);
  background: var(--bg-glass);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

.orders-table th {
  background: var(--gradient-primary);
  color: var(--bg-primary);
  padding: var(--spacing-lg);
  text-align: left;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 0.9em;
}

.orders-table td {
  padding: var(--spacing-lg);
  border-bottom: 1px solid var(--border-primary);
  color: var(--text-primary);
  font-weight: 400;
}

.orders-table tr:hover {
  background: rgba(0, 255, 255, 0.05);
}

.orders-table tr:last-child td {
  border-bottom: none;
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

/* Responsive */
@media (max-width: 768px) {
  .admin-container {
    padding: var(--spacing-md);
  }
  
  .admin-header h1 {
    font-size: 2.2em;
  }
  
  .admin-stats {
    grid-template-columns: 1fr;
  }
  
  .orders-table {
    font-size: 0.9em;
  }
  
  .orders-table th,
  .orders-table td {
    padding: var(--spacing-sm);
  }
  
  .logout-btn {
    position: static;
    margin-bottom: var(--spacing-lg);
    width: 100%;
  }
}
</style>
</head>
<body>
<div class="admin-container">
  <div class="admin-header">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p>Manage your NSP Gadgets orders and analytics</p>
  </div>
  

  
  <div class="admin-stats">
    <div class="stat-card">
      <i class="fas fa-shopping-cart"></i>
      <h3><?= mysqli_num_rows($orders) ?></h3>
      <p>Total Orders</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-dollar-sign"></i>
      <h3>₹<?= number_format(mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) as total FROM orders"))['total'] ?? 0, 2) ?></h3>
      <p>Total Revenue</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-users"></i>
      <h3><?= mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT customer_email FROM orders")) ?></h3>
      <p>Unique Customers</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-calendar-day"></i>
      <h3><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders WHERE DATE(order_date) = CURDATE()")) ?></h3>
      <p>Today's Orders</p>
    </div>
    <div class="stat-card">
      <i class="fas fa-exclamation-triangle"></i>
      <h3><?= $damage_count ?></h3>
      <p>Damage Reports</p>
    </div>
  </div>
  
  <div class="orders-section">
    <h2><i class="fas fa-list-alt"></i> Recent Orders</h2>
    <table class="orders-table">
      <thead>
        <tr>
          <th><i class="fas fa-hashtag"></i> Order ID</th>
          <th><i class="fas fa-user"></i> Customer</th>
          <th><i class="fas fa-envelope"></i> Email</th>
          <th><i class="fas fa-box"></i> Items</th>
          <th><i class="fas fa-dollar-sign"></i> Total</th>
          <th><i class="fas fa-calendar"></i> Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($orders)){ ?>
        <tr>
          <td><strong>#<?= $row['id'] ?></strong></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= htmlspecialchars($row['customer_email']) ?></td>
          <td><?= htmlspecialchars($row['items']) ?></td>
          <td><strong>₹<?= number_format($row['total'], 2) ?></strong></td>
          <td><?= date('M j, Y', strtotime($row['order_date'])) ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  
  <?php if(!empty($damage_reports)){ ?>
  <div class="orders-section" style="margin-top: var(--spacing-xxl);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-lg);">
      <h2><i class="fas fa-exclamation-circle"></i> Recent Damage Reports</h2>
      <a href="admin-reports.php" class="btn btn-secondary">View All Reports</a>
    </div>
    <table class="orders-table">
      <thead>
        <tr>
          <th><i class="fas fa-user"></i> Customer</th>
          <th><i class="fas fa-envelope"></i> Email</th>
          <th><i class="fas fa-box"></i> Order ID</th>
          <th><i class="fas fa-alert"></i> Severity</th>
          <th><i class="fas fa-comment"></i> Description</th>
          <th><i class="fas fa-calendar"></i> Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($damage_reports as $report){ ?>
        <tr>
          <td><?= htmlspecialchars($report['customer_name'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($report['customer_email'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($report['order_id'] ?? 'N/A') ?></td>
          <td><span style="color: var(--primary-magenta); font-weight: bold;"><?= strtoupper(htmlspecialchars($report['severity'] ?? 'MEDIUM')) ?></span></td>
          <td><?= substr(htmlspecialchars($report['description'] ?? ''), 0, 50) ?>...</td>
          <td><?= isset($report['created_at']) ? date('M j, Y', strtotime($report['created_at'])) : 'N/A' ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
</div>

<button class="logout-btn" onclick="window.location.href='logout.php'">
  <i class="fas fa-sign-out-alt"></i> Logout
</button>
</body>
</html>