<?php
require_once 'config.php';

// Set content type header
header('Content-Type: application/json');

try {
    $conn = getConnection();
    
    // Fetch announcements ordered by creation date (newest first)
    $sql = "SELECT id, title, category, message, created_at 
            FROM announcements 
            ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    
    $announcements = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $announcements[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'category' => $row['category'],
                'message' => $row['message'],
                'created_at' => $row['created_at']
            ];
        }
    }
    
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'announcements' => $announcements
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching announcements: ' . $e->getMessage()
    ]);
}
?>