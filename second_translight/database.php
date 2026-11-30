<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'translight');

// Create connection
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Create users table if not exists
function createTables() {
    $conn = getConnection();
    
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        // Check if admin user exists, if not create one
        $checkAdmin = $conn->query("SELECT id FROM users WHERE email = 'admin@translight.com'");
        if ($checkAdmin->num_rows == 0) {
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (email, password, full_name) VALUES ('admin@translight.com', '$hashedPassword', 'Administrator')");
        }
    }
    
    $conn->close();
}

// Call function to create tables
createTables();
?>
