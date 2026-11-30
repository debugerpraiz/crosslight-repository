<?php
require_once 'config.php';

// Test user registration
$conn = getConnection();

// Check current user count
$result = $conn->query("SELECT COUNT(*) as total FROM user");
$userCount = 0;
if ($result) {
    $row = $result->fetch_assoc();
    $userCount = $row['total'];
}

// Test inserting a new user
$testEmail = 'testuser@example.com';
$testName = 'Test User';
$testPassword = password_hash('test123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO user (email, password, full_name) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $testEmail, $testPassword, $testName);

if ($stmt->execute()) {
    echo "<h2 style='color: green;'>✓ User registration test successful!</h2>";
    echo "<p>Test user created: $testName ($testEmail)</p>";
} else {
    echo "<h2 style='color: red;'>✗ User registration test failed!</h2>";
    echo "<p>Error: " . $conn->error . "</p>";
}

// Check updated user count
$result = $conn->query("SELECT COUNT(*) as total FROM user");
if ($result) {
    $row = $result->fetch_assoc();
    $newUserCount = $row['total'];
    echo "<p>Previous user count: $userCount</p>";
    echo "<p>Current user count: $newUserCount</p>";
    if ($newUserCount > $userCount) {
        echo "<p style='color: green;'>✓ User count increased correctly!</p>";
    } else {
        echo "<p style='color: red;'>✗ User count did not increase!</p>";
    }
}

// Show all users
echo "<h3>All Users in Database:</h3>";
$result = $conn->query("SELECT id, email, full_name, created_at FROM user ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Email</th><th>Name</th><th>Created At</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found in database.</p>";
}

$conn->close();
?>
