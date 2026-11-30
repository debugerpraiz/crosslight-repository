<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    $errors = [];

    // Validation
    if (empty($name)) {
        $errors['name'] = 'Name is required';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }

    if (empty($subject)) {
        $errors['subject'] = 'Subject is required';
    }

    if (empty($message)) {
        $errors['message'] = 'Message is required';
    }

    if (empty($errors)) {
        $conn = getConnection();
        // Insert into contacts_messages table
        $stmt = $conn->prepare("INSERT INTO contacts_messages (name, email, phone, subject, message, newsletter, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssi", $name, $email, $phone, $subject, $message, $newsletter);

        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Thank you! Your message has been sent successfully. We\'ll get back to you within 24 hours.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to send message. Please try again.'
            ]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
    }

    exit();
}
?>
