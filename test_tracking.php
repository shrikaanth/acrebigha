<?php
/**
 * Test script for visitor tracking system
 * Use this to verify tracking is working properly
 */

// Include tracking system
include_once 'include_visitor_tracking.php';

// Include cookie consent
require_once 'cookie_consent.php';

echo "<h2>Visitor Tracking Test</h2>";

// Check consent status
$consent_status = getConsentStatus();
echo "<p><strong>Consent Status:</strong> " . (is_array($consent_status) ? $consent_status['status'] : $consent_status) . "</p>";

// Check if user has consented
if (hasUserConsented()) {
    echo "<p style='color: green;'>✅ User has consented to tracking</p>";
    
    // Check session data
    if (isset($_SESSION['visitor_id'])) {
        echo "<p style='color: green;'>✅ Visitor ID in session: " . $_SESSION['visitor_id'] . "</p>";
        echo "<p style='color: green;'>✅ Is new visitor: " . ($_SESSION['is_new_visitor'] ? 'Yes' : 'No') . "</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ No visitor ID in session</p>";
    }
    
    // Test database connection
    try {
        require_once 'config.php';
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM visitor_tracking");
        $result = $stmt->fetch();
        echo "<p style='color: green;'>✅ Database connection working. Total visitors: " . $result['count'] . "</p>";
        
        // Show recent visitors
        $stmt = $pdo->query("SELECT * FROM visitor_tracking ORDER BY created_at DESC LIMIT 5");
        $visitors = $stmt->fetchAll();
        
        if ($visitors) {
            echo "<h3>Recent Visitors:</h3>";
            echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
            echo "<tr><th>ID</th><th>IP</th><th>Country</th><th>City</th><th>Device</th><th>Time</th></tr>";
            foreach ($visitors as $visitor) {
                echo "<tr>";
                echo "<td>" . $visitor['id'] . "</td>";
                echo "<td>" . $visitor['ip_address'] . "</td>";
                echo "<td>" . $visitor['country'] . "</td>";
                echo "<td>" . $visitor['city'] . "</td>";
                echo "<td>" . $visitor['device_type'] . "</td>";
                echo "<td>" . $visitor['created_at'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>❌ User has NOT consented to tracking</p>";
    echo "<p>Cookie consent banner should be showing.</p>";
}

// Show current cookies
echo "<h3>Current Cookies:</h3>";
echo "<pre>";
print_r($_COOKIE);
echo "</pre>";

// Show session data
echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

?>

<style>
body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; }
table { margin: 20px 0; }
th, td { padding: 8px; text-align: left; }
th { background: #f0f0f0; }
</style>
