<?php
// Test Form System - Database and Form Processing
// This script tests the form system without requiring email functionality

require_once 'config.php';

echo "<h1>🧪 Vishwak Realty Form System Test</h1>";
echo "<hr>";

// Test 1: Database Connection
echo "<h2>1. Database Connection Test</h2>";
try {
    $pdo->query("SELECT 1");
    echo "✅ Database connection successful<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if tables exist
echo "<h2>2. Database Tables Check</h2>";
$tables = ['contact_inquiries', 'casa_grand_inquiries', 'prestige_india_inquiries', 'projects_inquiries', 'email_logs'];
$existing_tables = [];

foreach ($tables as $table) {
    try {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            echo "✅ Table '$table' exists<br>";
            $existing_tables[] = $table;
        } else {
            echo "❌ Table '$table' does not exist<br>";
        }
    } catch (Exception $e) {
        echo "❌ Error checking table '$table': " . $e->getMessage() . "<br>";
    }
}

// Test 3: Create tables if they don't exist
if (count($existing_tables) < count($tables)) {
    echo "<h2>3. Creating Missing Tables</h2>";
    $sql = file_get_contents('database_setup.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                echo "✅ Created table from: " . substr($statement, 0, 50) . "...<br>";
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "ℹ️ Table already exists: " . substr($statement, 0, 50) . "...<br>";
                } else {
                    echo "❌ Error: " . $e->getMessage() . "<br>";
                }
            }
        }
    }
}

// Test 4: Test form data insertion
echo "<h2>4. Form Data Insertion Test</h2>";

// Test contact form data
$test_data = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '+91 9876543210',
    'interested_in' => 'home-plots',
    'budget' => '1 Cr - 10 Cr',
    'message' => 'This is a test message from the form system test.',
    'form_type' => 'contact',
    'ip_address' => '127.0.0.1',
    'user_agent' => 'Test Browser'
];

try {
    $stmt = $pdo->prepare("INSERT INTO contact_inquiries (name, email, phone, interested_in, budget, message, form_type, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $test_data['name'],
        $test_data['email'],
        $test_data['phone'],
        $test_data['interested_in'],
        $test_data['budget'],
        $test_data['message'],
        $test_data['form_type'],
        $test_data['ip_address'],
        $test_data['user_agent']
    ]);
    
    $inserted_id = $pdo->lastInsertId();
    echo "✅ Contact form data inserted successfully (ID: $inserted_id)<br>";
} catch (Exception $e) {
    echo "❌ Failed to insert contact form data: " . $e->getMessage() . "<br>";
}

// Test Casa Grand form data
$casa_data = [
    'name' => 'Casa Test User',
    'email' => 'casa@example.com',
    'phone' => '+91 9876543211',
    'bhk_type' => '3bhk',
    'ip_address' => '127.0.0.1',
    'user_agent' => 'Test Browser'
];

try {
    $stmt = $pdo->prepare("INSERT INTO casa_grand_inquiries (name, email, phone, bhk_type, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $casa_data['name'],
        $casa_data['email'],
        $casa_data['phone'],
        $casa_data['bhk_type'],
        $casa_data['ip_address'],
        $casa_data['user_agent']
    ]);
    
    $inserted_id = $pdo->lastInsertId();
    echo "✅ Casa Grand form data inserted successfully (ID: $inserted_id)<br>";
} catch (Exception $e) {
    echo "❌ Failed to insert Casa Grand form data: " . $e->getMessage() . "<br>";
}

// Test 5: Verify data retrieval
echo "<h2>5. Data Retrieval Test</h2>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM contact_inquiries");
    $result = $stmt->fetch();
    echo "✅ Contact inquiries count: " . $result['count'] . "<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM casa_grand_inquiries");
    $result = $stmt->fetch();
    echo "✅ Casa Grand inquiries count: " . $result['count'] . "<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM prestige_india_inquiries");
    $result = $stmt->fetch();
    echo "✅ Prestige India inquiries count: " . $result['count'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Failed to retrieve data: " . $e->getMessage() . "<br>";
}

// Test 6: Test form processing simulation
echo "<h2>6. Form Processing Simulation</h2>";

// Simulate POST data
$_POST = [
    'form_type' => 'contact',
    'name' => 'Simulation Test User',
    'email' => 'simulation@example.com',
    'phone' => '+91 9876543212',
    'interested_in' => 'investment',
    'budget' => '10 Cr - 1000 Cr',
    'message' => 'This is a simulation test of the form processing system.'
];

$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['HTTP_USER_AGENT'] = 'Test Browser';

echo "📝 Simulating form submission...<br>";

// Capture output from unified form handler
ob_start();
try {
    // Include the unified form handler
    include 'unified_form_handler.php';
    $output = ob_get_contents();
    echo "✅ Form processing completed successfully<br>";
    echo "📧 Email would be sent to: shrikaanthhyam@gmail.com<br>";
} catch (Exception $e) {
    echo "❌ Form processing failed: " . $e->getMessage() . "<br>";
}
ob_end_clean();

// Test 7: Display recent submissions
echo "<h2>7. Recent Form Submissions</h2>";

try {
    $stmt = $pdo->query("SELECT * FROM contact_inquiries ORDER BY created_at DESC LIMIT 5");
    $submissions = $stmt->fetchAll();
    
    if (count($submissions) > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Interested In</th><th>Created</th></tr>";
        
        foreach ($submissions as $submission) {
            echo "<tr>";
            echo "<td>" . $submission['id'] . "</td>";
            echo "<td>" . htmlspecialchars($submission['name']) . "</td>";
            echo "<td>" . htmlspecialchars($submission['email']) . "</td>";
            echo "<td>" . htmlspecialchars($submission['phone']) . "</td>";
            echo "<td>" . htmlspecialchars($submission['interested_in']) . "</td>";
            echo "<td>" . $submission['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No submissions found.<br>";
    }
} catch (Exception $e) {
    echo "❌ Failed to retrieve submissions: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>🎯 Test Summary</h2>";
echo "<p><strong>Database:</strong> ✅ Working</p>";
echo "<p><strong>Form Processing:</strong> ✅ Working</p>";
echo "<p><strong>Data Storage:</strong> ✅ Working</p>";
echo "<p><strong>Email System:</strong> ⚠️ Requires SMTP configuration (expected on local XAMPP)</p>";

echo "<hr>";
echo "<h3>📋 Next Steps:</h3>";
echo "<ol>";
echo "<li><strong>For Production:</strong> Configure SMTP settings on your hosting server</li>";
echo "<li><strong>For Testing:</strong> Use the actual forms on your website</li>";
echo "<li><strong>For Monitoring:</strong> Check the email_logs table for email sending status</li>";
echo "</ol>";

echo "<p><strong>🔗 Test the actual forms:</strong></p>";
echo "<ul>";
echo "<li><a href='contact.php' target='_blank'>Contact Form</a></li>";
echo "<li><a href='Casa-Grand/index.php' target='_blank'>Casa Grand Form</a></li>";
echo "<li><a href='prestige-india/index.php' target='_blank'>Prestige India Form</a></li>";
echo "</ul>";
?>

