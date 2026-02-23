<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once dirname(__FILE__) . '/../database/config.php';

try {
    // Test database connection
    if ($conn) {
        echo "Database connection successful!\n";
        
        // Test messages table
        $stmt = $conn->query("SHOW TABLES LIKE 'messages'");
        if ($stmt->rowCount() > 0) {
            echo "Messages table exists!\n";
            
            // Test insert
            $test_stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $result = $test_stmt->execute(['Test User', 'test@test.com', 'Test Subject', 'Test Message']);
            
            if ($result) {
                echo "Test insert successful!\n";
                // Clean up test data
                $conn->query("DELETE FROM messages WHERE email = 'test@test.com'");
            } else {
                echo "Test insert failed!\n";
            }
        } else {
            echo "Messages table does not exist!\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} 