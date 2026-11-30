<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "translight";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create job_applications table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    position_applied VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    expected_salary VARCHAR(100),
    experience INT,
    education TEXT,
    skills TEXT,
    cover_letter TEXT,
    resume_path VARCHAR(500),
    terms_agreed BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($sql)) {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>