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

// Create courses table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    duration VARCHAR(100),
    level VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($sql)) {
    echo "Error creating courses table: " . $conn->error;
}

// Create course_enrollments table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS course_enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    current_job VARCHAR(255),
    education TEXT,
    experience TEXT,
    motivation TEXT NOT NULL,
    course_id INT NOT NULL,
    terms_agreed BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
)";

if (!$conn->query($sql)) {
    echo "Error creating course_enrollments table: " . $conn->error;
}

// Insert default courses if they don't exist
$default_courses = [
    ['HR Basics', 'Intro to global HR practices.', '6 weeks', 'Beginner'],
    ['Advanced Recruitment', 'Strategies for international hiring.', '8 weeks', 'Intermediate'],
    ['Leadership & Development', 'Build high-performing remote teams.', '10 weeks', 'Advanced'],
    ['Digital HR Security', 'Protect data in global operations.', '4 weeks', 'All Levels']
];

foreach ($default_courses as $course) {
    $stmt = $conn->prepare("INSERT IGNORE INTO courses (title, description, duration, level) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $course[0], $course[1], $course[2], $course[3]);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>