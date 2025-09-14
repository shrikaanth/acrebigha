<?php
/**
 * Debug script for consent system
 */

// Start session
session_start();

// Include cookie consent
require_once 'cookie_consent.php';

echo "<h2>Consent Debug Information</h2>";

echo "<h3>Current Cookies:</h3>";
echo "<pre>";
print_r($_COOKIE);
echo "</pre>";

echo "<h3>Consent Functions Test:</h3>";
echo "<p>hasUserConsented(): " . (hasUserConsented() ? 'TRUE' : 'FALSE') . "</p>";

$consent_status = getConsentStatus();
echo "<p>getConsentStatus(): ";
if (is_array($consent_status)) {
    print_r($consent_status);
} else {
    echo $consent_status;
}
echo "</p>";

echo "<h3>Test Setting Consent:</h3>";
if (isset($_GET['test_consent'])) {
    setConsentCookie('accepted');
    echo "<p style='color: green;'>Consent cookie set! <a href='debug_consent.php'>Refresh to see result</a></p>";
}

echo "<p><a href='debug_consent.php?test_consent=1'>Click here to test setting consent</a></p>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

?>

<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
</style>
