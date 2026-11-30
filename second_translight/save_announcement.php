<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $message = $_POST['message'];

    $conn = getConnection();
    $sql = "INSERT INTO announcements (title, category, message) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $category, $message);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Announcement published successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving announcement: ' . $conn->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
