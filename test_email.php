<?php
// Test Email Functionality
// This script tests if emails can be sent from your server

$admin_email = 'shrikaanthhyam@gmail.com';
$from_email = 'noreply@acrebigha.com'; // Change this to your domain email

// Test email content
$subject = "Test Email from Vishwak Realty";
$message = "
    <h2>Test Email</h2>
    <p>This is a test email to verify that the email functionality is working correctly.</p>
    <p><strong>Sent at:</strong> " . date('Y-m-d H:i:s') . "</p>
    <p><strong>From:</strong> Vishwak Realty Contact System</p>
";

$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: $from_email\r\n";
$headers .= "Reply-To: $from_email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

echo "<h2>Email Test Results</h2>";
echo "<p><strong>To:</strong> $admin_email</p>";
echo "<p><strong>From:</strong> $from_email</p>";
echo "<p><strong>Subject:</strong> $subject</p>";

// Attempt to send email
$result = mail($admin_email, $subject, $message, $headers);

if ($result) {
    echo "<p style='color: green;'>✅ Email sent successfully!</p>";
    echo "<p>Check your inbox at <strong>$admin_email</strong> for the test email.</p>";
} else {
    echo "<p style='color: red;'>❌ Failed to send email.</p>";
    echo "<p>This could be due to:</p>";
    echo "<ul>";
    echo "<li>SMTP server not configured</li>";
    echo "<li>Email server restrictions</li>";
    echo "<li>Firewall blocking outbound emails</li>";
    echo "<li>PHP mail() function disabled</li>";
    echo "</ul>";
    echo "<p><strong>Note:</strong> On local development (XAMPP), email sending might not work without proper SMTP configuration.</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If email test failed, configure SMTP settings in your hosting environment</li>";
echo "<li>Run <a href='setup_database.php'>setup_database.php</a> to create database tables</li>";
echo "<li>Test the contact forms to ensure they work properly</li>";
echo "</ol>";
?>
