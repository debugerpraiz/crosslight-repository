<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $adminEmail = trim($_POST['email']);
    $adminPassword = trim($_POST['password']);
    
    // Admin credentials for validation
    $adminCredentials = [
        'admin@crosslight.com' => 'admin123',
        'manager@crosslight.com' => 'manager123',
        'director@crosslight.com' => 'director123',
        'supervisor@crosslight.com' => 'supervisor123',
        'coordinator@crosslight.com' => 'coordinator123',
        'officer@crosslight.com' => 'officer123',
        'executive@crosslight.com' => 'executive123',
        'chief@crosslight.com' => 'chief123'
    ];
    
    // Validate admin credentials
    if (isset($adminCredentials[$adminEmail]) && $adminCredentials[$adminEmail] === $adminPassword) {
        // Set admin session
        if (!isset($_SESSION)) session_start();
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_email'] = $adminEmail;
        $_SESSION['logged_in'] = true;
        
        echo json_encode([
            'success' => true,
            'message' => 'Admin login successful'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid admin credentials'
        ]);
    }
    exit();
}
?>
