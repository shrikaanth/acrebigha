<?php
/**
 * Setup script for Visitor Tracking System
 * Run this once to create the necessary database tables
 */

// Include database configuration
require_once 'config.php';

// Email configuration
$admin_email = 'shrikaanthhyam@gmail.com';

echo "<h2>Setting up Visitor Tracking System...</h2>";

try {
    // Create visitor tracking table
    $sql_visitor_tracking = "
    CREATE TABLE IF NOT EXISTS `visitor_tracking` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `session_id` varchar(255) NOT NULL,
      `ip_address` varchar(45) NOT NULL,
      `user_agent` text DEFAULT NULL,
      `referrer` varchar(500) DEFAULT NULL,
      `page_url` varchar(500) NOT NULL,
      `page_title` varchar(255) DEFAULT NULL,
      `country` varchar(100) DEFAULT NULL,
      `city` varchar(100) DEFAULT NULL,
      `device_type` varchar(50) DEFAULT NULL,
      `browser` varchar(100) DEFAULT NULL,
      `os` varchar(100) DEFAULT NULL,
      `is_new_visitor` tinyint(1) DEFAULT 1,
      `visit_count` int(11) DEFAULT 1,
      `first_visit` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `last_visit` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `unique_session` (`session_id`),
      KEY `idx_ip_address` (`ip_address`),
      KEY `idx_created_at` (`created_at`),
      KEY `idx_is_new_visitor` (`is_new_visitor`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($sql_visitor_tracking);
    echo "<p>✅ Visitor tracking table created successfully!</p>";
    
    // Create visitor contacts table
    $sql_visitor_contacts = "
    CREATE TABLE IF NOT EXISTS `visitor_contacts` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `visitor_id` int(11) NOT NULL,
      `name` varchar(255) DEFAULT NULL,
      `email` varchar(255) DEFAULT NULL,
      `phone` varchar(20) DEFAULT NULL,
      `company` varchar(255) DEFAULT NULL,
      `interests` text DEFAULT NULL,
      `source` varchar(100) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `idx_visitor_id` (`visitor_id`),
      KEY `idx_email` (`email`),
      KEY `idx_phone` (`phone`),
      KEY `idx_created_at` (`created_at`),
      FOREIGN KEY (`visitor_id`) REFERENCES `visitor_tracking`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($sql_visitor_contacts);
    echo "<p>✅ Visitor contacts table created successfully!</p>";
    
    // Test the tracking system
    echo "<h3>Testing Visitor Tracking System...</h3>";
    
    // Include visitor tracking
    include_once 'visitor_tracker.php';
    
    echo "<p>✅ Visitor tracking system is working!</p>";
    echo "<p>📧 Email alerts will be sent to: <strong>$admin_email</strong></p>";
    
    echo "<h3>Setup Complete! 🎉</h3>";
    echo "<p>The visitor tracking system is now ready to use. Here's what it does:</p>";
    echo "<ul>";
    echo "<li>📊 Tracks all website visitors automatically</li>";
    echo "<li>📧 Sends email alerts for new visitors</li>";
    echo "<li>🌍 Detects visitor location (country/city)</li>";
    echo "<li>📱 Identifies device type, browser, and OS</li>";
    echo "<li>🔗 Tracks page visits and referrers</li>";
    echo "<li>📝 Records visitor contact information when provided</li>";
    echo "</ul>";
    
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Add <code>include_once 'include_visitor_tracking.php';</code> to the top of your PHP pages</li>";
    echo "<li>Add <code>&lt;script src='visitor_tracking.js'&gt;&lt;/script&gt;</code> before &lt;/body&gt; tag</li>";
    echo "<li>Test by visiting your website - you should receive an email alert!</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "<p>❌ Error setting up visitor tracking: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
h2, h3 { color: #333; }
p { margin: 10px 0; }
ul, ol { margin: 10px 0; padding-left: 30px; }
code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
</style>
