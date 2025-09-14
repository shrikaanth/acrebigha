<?php
/**
 * GDPR-Compliant Visitor Tracking Include
 * Ethical tracking with user consent and privacy protection
 * Add this line to the top of your PHP files: include_once 'include_visitor_tracking.php';
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include cookie consent system
require_once 'cookie_consent.php';

// Check if user has consented to tracking
$user_consented = hasUserConsented();

// Only track if user has consented
if ($user_consented) {
    // Include visitor tracking with consent
    include_once 'visitor_tracker.php';
} else {
    // Set flag to show cookie consent banner
    if (!defined('SHOW_COOKIE_CONSENT')) {
        define('SHOW_COOKIE_CONSENT', true);
    }
}
?>
