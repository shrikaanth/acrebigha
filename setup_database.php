<?php
// Database Setup Script for Vishwak Realty
// Run this script once to create all necessary tables

require_once 'config.php';

try {
    // Read the SQL file
    $sql = file_get_contents('database_setup.sql');
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                $success_count++;
                echo "✅ Successfully executed: " . substr($statement, 0, 50) . "...\n";
            } catch (PDOException $e) {
                $error_count++;
                echo "❌ Error executing statement: " . $e->getMessage() . "\n";
                echo "Statement: " . substr($statement, 0, 100) . "...\n\n";
            }
        }
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    echo "Database Setup Complete!\n";
    echo "✅ Successful statements: $success_count\n";
    echo "❌ Failed statements: $error_count\n";
    echo str_repeat("=", 50) . "\n";
    
    if ($error_count === 0) {
        echo "\n🎉 All tables created successfully!\n";
        echo "Your forms are now ready to work with the database.\n";
    } else {
        echo "\n⚠️  Some statements failed. Please check the errors above.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Fatal error: " . $e->getMessage() . "\n";
}
?>
