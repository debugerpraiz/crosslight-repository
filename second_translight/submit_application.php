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
    $position = trim($_POST['position'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $experience = intval($_POST['experience'] ?? 0);
    $education = trim($_POST['education'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    $terms = isset($_POST['terms']);

    // Validate required fields
    if (empty($full_name) || empty($email) || empty($phone) || empty($position)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit();
    }

    // Handle resume upload
    $resume_path = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/resumes/';
        
        // Create uploads directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = uniqid() . '_' . basename($_FILES['resume']['name']);
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check file type
        $allowed_types = ['pdf', 'doc', 'docx'];
        if (!in_array($file_type, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Please upload a PDF, DOC, or DOCX file']);
            exit();
        }
        
        // Check file size (5MB max)
        if ($_FILES['resume']['size'] > 5000000) {
            echo json_encode(['success' => false, 'message' => 'File size must be under 5MB']);
            exit();
        }
        
        if (move_uploaded_file($_FILES['resume']['tmp_name'], $target_file)) {
            $resume_path = $target_file;
        } else {
            echo json_encode(['success' => false, 'message' => 'Error uploading resume file']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Please upload your resume']);
        exit();
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO job_applications (full_name, email, phone, position_applied, location, expected_salary, experience, education, skills, cover_letter, resume_path, terms_agreed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssisssss", $full_name, $email, $phone, $position, $location, $salary, $experience, $education, $skills, $cover_letter, $resume_path, $terms);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Application submitted successfully! We will contact you soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting application: ' . $conn->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>