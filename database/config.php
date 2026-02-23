<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Default XAMPP MySQL username
define('DB_PASS', '');          // Default XAMPP MySQL password is empty
define('DB_NAME', 'iportfolio');

// Create database connection
try {
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?> 