<?php
/**
 * Visitor Dashboard - View visitor statistics
 * Simple admin dashboard to view visitor tracking data
 */

// Include database configuration
require_once 'config.php';

// Enhanced security authentication
$admin_password = 'VishwakRealty2024!'; // Strong password - change this!
$session_timeout = 3600; // 1 hour
$is_authenticated = false;

if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
    $is_authenticated = true;
    session_start();
    $_SESSION['admin_authenticated'] = true;
}

if (isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated']) {
    $is_authenticated = true;
}

if (!$is_authenticated) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Admin Login - Visitor Dashboard</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 400px; margin: 100px auto; padding: 20px; }
            .login-form { background: #f9f9f9; padding: 30px; border-radius: 10px; }
            input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
            button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
            button:hover { background: #0056b3; }
        </style>
    </head>
    <body>
        <div class="login-form">
            <h2>🔐 Admin Login</h2>
            <form method="POST">
                <input type="password" name="password" placeholder="Enter admin password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Get visitor statistics
try {
    // Total visitors
    $stmt = $pdo->query("SELECT COUNT(*) as total_visitors FROM visitor_tracking");
    $total_visitors = $stmt->fetch()['total_visitors'];
    
    // New visitors today
    $stmt = $pdo->query("SELECT COUNT(*) as new_today FROM visitor_tracking WHERE DATE(created_at) = CURDATE()");
    $new_today = $stmt->fetch()['new_today'];
    
    // Top countries
    $stmt = $pdo->query("SELECT country, COUNT(*) as count FROM visitor_tracking WHERE country != 'Unknown' AND country != 'Local' GROUP BY country ORDER BY count DESC LIMIT 10");
    $top_countries = $stmt->fetchAll();
    
    // Device types
    $stmt = $pdo->query("SELECT device_type, COUNT(*) as count FROM visitor_tracking GROUP BY device_type ORDER BY count DESC");
    $device_types = $stmt->fetchAll();
    
    // Recent visitors
    $stmt = $pdo->query("SELECT * FROM visitor_tracking ORDER BY created_at DESC LIMIT 20");
    $recent_visitors = $stmt->fetchAll();
    
    // Page views
    $stmt = $pdo->query("SELECT page_title, COUNT(*) as views FROM visitor_tracking GROUP BY page_title ORDER BY views DESC LIMIT 10");
    $page_views = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Dashboard - Vishwak Realty</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stat-number { font-size: 2em; font-weight: bold; color: #007bff; }
        .stat-label { color: #666; margin-top: 5px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .logout { float: right; background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .logout:hover { background: #c82333; }
        .refresh { background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; margin-right: 10px; }
        .refresh:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Visitor Dashboard - Vishwak Realty</h1>
            <a href="?logout=1" class="logout">Logout</a>
            <a href="?" class="refresh">🔄 Refresh</a>
        </div>
        
        <?php if (isset($error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($total_visitors); ?></div>
                <div class="stat-label">Total Visitors</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo number_format($new_today); ?></div>
                <div class="stat-label">New Visitors Today</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($top_countries); ?></div>
                <div class="stat-label">Countries</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($page_views); ?></div>
                <div class="stat-label">Pages Tracked</div>
            </div>
        </div>
        
        <div class="table-container">
            <h3>🌍 Top Countries</h3>
            <table>
                <thead>
                    <tr><th>Country</th><th>Visitors</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($top_countries as $country): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($country['country']); ?></td>
                            <td><?php echo number_format($country['count']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-container">
            <h3>📱 Device Types</h3>
            <table>
                <thead>
                    <tr><th>Device Type</th><th>Count</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($device_types as $device): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($device['device_type']); ?></td>
                            <td><?php echo number_format($device['count']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-container">
            <h3>📄 Top Pages</h3>
            <table>
                <thead>
                    <tr><th>Page</th><th>Views</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($page_views as $page): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($page['page_title']); ?></td>
                            <td><?php echo number_format($page['views']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-container">
            <h3>👥 Recent Visitors</h3>
            <table>
                <thead>
                    <tr><th>Time</th><th>Location</th><th>Device</th><th>Page</th><th>Visits</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_visitors as $visitor): ?>
                        <tr>
                            <td><?php echo date('M j, Y H:i', strtotime($visitor['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($visitor['city'] . ', ' . $visitor['country']); ?></td>
                            <td><?php echo htmlspecialchars($visitor['device_type'] . ' (' . $visitor['browser'] . ')'); ?></td>
                            <td><?php echo htmlspecialchars($visitor['page_title']); ?></td>
                            <td><?php echo $visitor['visit_count']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
// Handle logout
if (isset($_GET['logout'])) {
    session_start();
    session_destroy();
    header('Location: visitor_dashboard.php');
    exit;
}
?>
