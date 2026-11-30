<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "translight";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $current_job = trim($_POST['current_job'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $motivation = trim($_POST['motivation'] ?? '');
    $course_id = intval($_POST['course_id'] ?? 0);
    $terms = isset($_POST['terms']);

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($country) || empty($motivation) || empty($course_id)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit();
    }

    // Validate course ID
    $stmt = $conn->prepare("SELECT id FROM courses WHERE id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid course selected']);
        exit();
    }
    
    $stmt->close();

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO course_enrollments (full_name, email, phone, country, current_job, education, experience, motivation, course_id, terms_agreed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssii", $full_name, $email, $phone, $country, $current_job, $education, $experience, $motivation, $course_id, $terms);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Enrollment submitted successfully! You will receive a confirmation email soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting enrollment: ' . $conn->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>