<?php
/**
 * Quick setup script for visitor tracking
 * Run this once to set up the database tables
 */

require_once 'config.php';

echo "<h2>Quick Setup - Visitor Tracking</h2>";

try {
    // Create visitor tracking table
    $sql = "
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
    
    $pdo->exec($sql);
    echo "<p style='color: green;'>✅ Visitor tracking table created successfully!</p>";
    
    // Create visitor contacts table
    $sql2 = "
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
      KEY `idx_created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($sql2);
    echo "<p style='color: green;'>✅ Visitor contacts table created successfully!</p>";
    
    // Test the tracking system
    echo "<h3>Testing Tracking System...</h3>";
    
    // Include tracking
    include_once 'include_visitor_tracking.php';
    
    echo "<p style='color: green;'>✅ Tracking system loaded successfully!</p>";
    
    echo "<h3>Setup Complete! 🎉</h3>";
    echo "<p>Your visitor tracking system is now ready to use.</p>";
    echo "<p><a href='test_tracking.php'>Test the tracking system</a></p>";
    echo "<p><a href='debug_consent.php'>Debug consent system</a></p>";
    echo "<p><a href='visitor_dashboard.php'>View visitor dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
</style>
