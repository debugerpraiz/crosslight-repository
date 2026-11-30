<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'translight');

// Create database connection function
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Initialize session
session_start();

// Create all required tables if they don't exist
function createDatabaseTables() {
    $conn = getConnection();
    
    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS user (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Courses table
    $sql = "CREATE TABLE IF NOT EXISTS courses (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        icon VARCHAR(50) DEFAULT 'book-open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Jobs table
    $sql = "CREATE TABLE IF NOT EXISTS jobs (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        company VARCHAR(255),
        location VARCHAR(255),
        description TEXT,
        requirements TEXT,
        salary VARCHAR(100),
        job_type VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Job Applications table
    $sql = "CREATE TABLE IF NOT EXISTS job_application (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        job_id INT(11),
        user_id INT(11),
        full_name VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(20),
        resume TEXT,
        cover_letter TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
    )";
    $conn->query($sql);
    
    // Announcements table
    $sql = "CREATE TABLE IF NOT EXISTS announcements (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Contact Messages table
    $sql = "CREATE TABLE IF NOT EXISTS contacts_messages (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255),
        message TEXT NOT NULL,
        newsletter TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Course Enrollment table
    $sql = "CREATE TABLE IF NOT EXISTS course_enrollment (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11),
        course_id INT(11),
        enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE,
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        UNIQUE KEY unique_enrollment (user_id, course_id)
    )";
    $conn->query($sql);
    
    // Create default admin user if it doesn't exist
    $checkAdmin = $conn->query("SELECT id FROM user WHERE email = 'admin@translight.com'");
    if ($checkAdmin->num_rows == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $conn->query("INSERT INTO user (email, password, full_name) VALUES ('admin@translight.com', '$hashedPassword', 'Administrator')");
    }
    
    $conn->close();
}

// Call function to ensure tables exist
createDatabaseTables();
?>