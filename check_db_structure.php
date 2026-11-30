<?php
require_once 'db_connect.php';

echo "<h2>Database Connection Test</h2>";
echo "<p>Connected to database: translight</p>";

// Check if tables exist
$tables = ['user', 'courses', 'jobs', 'job_application', 'announcements', 'contacts_messages'];

echo "<h3>Table Structure:</h3>";
foreach ($tables as $table) {
    $result = $conn->query("SHOW COLUMNS FROM $table");
    if ($result) {
        echo "<h4>Table: $table</h4>";
        echo "<table border='1'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "<td>{$row['Extra']}</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    } else {
        echo "<p>Table $table does not exist or error: " . $conn->error . "</p>";
    }
}

$conn->close();
?>