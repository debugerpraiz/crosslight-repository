<?php
echo "Testing database connections...\n\n";

// Test db_connect.php
echo "1. Testing db_connect.php: ";
try {
    require_once 'db_connect.php';
    echo "✓ Connected successfully\n";
    $conn->close();
} catch (Exception $e) {
    echo "✗ Failed: " . $e->getMessage() . "\n";
}

// Test db.php
echo "2. Testing db.php: ";
try {
    require_once 'db.php';
    echo "✓ Connected successfully\n";
    $conn->close();
} catch (Exception $e) {
    echo "✗ Failed: " . $e->getMessage() . "\n";
}

// Test database.php
echo "3. Testing database.php: ";
try {
    require_once 'database.php';
    echo "✓ Connected successfully\n";
    $conn = getConnection();
    $conn->close();
} catch (Exception $e) {
    echo "✗ Failed: " . $e->getMessage() . "\n";
}

echo "\nDatabase connection tests completed.\n";
?>
