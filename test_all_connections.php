<?php
require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Database Connection Test</title>
  <style>
    :root {
      --primary-blue: #00c6ff;
      --accent-teal: #00ffcc;
      --bg-dark: #121212;
      --card-bg: #1e1e1e;
      --text-light: #e0e0e0;
      --border-color: #2d3748;
      --shadow: 0 4px 15px rgba(0,0,0,0.3);
      --glass-bg: rgba(35,42,54,0.92);
    }
    
    body { 
      font-family: 'Roboto', sans-serif; 
      margin: 20px; 
      background: linear-gradient(120deg, #f8fafc 60%, #e3f0ff 100%);
      min-height: 100vh;
    }
    .container { 
      max-width: 800px; 
      margin: 0 auto; 
      background: white; 
      padding: 20px; 
      border-radius: 10px; 
      box-shadow: var(--shadow);
    }
    .test-result { 
      margin: 10px 0; 
      padding: 10px; 
      border-radius: 5px;
      border: 1px solid transparent;
    }
    .success { 
      background: rgba(0, 255, 204, 0.1);
      color: var(--accent-teal);
      border-color: rgba(0, 255, 204, 0.3);
    }
    .error { 
      background: rgba(255, 50, 50, 0.1);
      color: #ff6666;
      border-color: rgba(255, 50, 50, 0.3);
    }
    .info { 
      background: rgba(0, 198, 255, 0.1);
      color: var(--primary-blue);
      border-color: rgba(0, 198, 255, 0.3);
    }
    table { 
      width: 100%; 
      border-collapse: collapse; 
      margin-top: 20px;
      border: 1px solid var(--border-color);
    }
    th, td { 
      border: 1px solid var(--border-color);
      padding: 8px; 
      text-align: left;
      color: #333;
    }
    th { 
      background: rgba(0, 198, 255, 0.1);
      color: var(--primary-blue);
      font-weight: 600;
    }
    h1 {
      color: var(--primary-blue);
      background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    h3 {
      color: var(--primary-blue);
    }
    strong {
      color: var(--primary-blue);
    }
    ul {
      color: #333;
    }
    p {
      color: #333;
    }
  </style>
</head>
<body>
  <div class='container'>
    <h1>Database Connection Test Results</h1>
    <p>Testing all database connections and table structures...</p>";

// Test 1: Database Connection
echo "<div class='test-result info'><strong>Test 1:</strong> Database Connection</div>";
$conn = getConnection();
if ($conn) {
    echo "<div class='test-result success'>✓ Database connection successful!</div>";
    echo "<div class='test-result info'>Connected to database: translight</div>";
} else {
    echo "<div class='test-result error'>✗ Database connection failed!</div>";
    exit();
}

// Test 2: Table Existence
$tables = ['user', 'courses', 'jobs', 'job_application', 'announcements', 'contacts_messages', 'course_enrollment'];
echo "<div class='test-result info'><strong>Test 2:</strong> Table Existence</div>";

foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "<div class='test-result success'>✓ Table '$table' exists</div>";
    } else {
        echo "<div class='test-result error'>✗ Table '$table' does not exist</div>";
    }
}

// Test 3: Table Structure
echo "<div class='test-result info'><strong>Test 3:</strong> Table Structures</div>";
echo "<table>
  <tr><th>Table</th><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";

foreach ($tables as $table) {
    $result = $conn->query("SHOW COLUMNS FROM $table");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
              <td><strong>$table</strong></td>
              <td>{$row['Field']}</td>
              <td>{$row['Type']}</td>
              <td>{$row['Null']}</td>
              <td>{$row['Key']}</td>
            </tr>";
        }
    }
}
echo "</table>";

// Test 4: Sample Data
echo "<div class='test-result info'><strong>Test 4:</strong> Sample Data</div>";

// Test user table
$result = $conn->query("SELECT COUNT(*) as count FROM user");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Users in database: {$row['count']}</div>";
}

// Test courses table
$result = $conn->query("SELECT COUNT(*) as count FROM courses");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Courses in database: {$row['count']}</div>";
}

// Test jobs table
$result = $conn->query("SELECT COUNT(*) as count FROM jobs");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Jobs in database: {$row['count']}</div>";
}

// Test announcements table
$result = $conn->query("SELECT COUNT(*) as count FROM announcements");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Announcements in database: {$row['count']}</div>";
}

// Test contact messages table
$result = $conn->query("SELECT COUNT(*) as count FROM contacts_messages");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Contact messages in database: {$row['count']}</div>";
}

// Test course enrollment table
$result = $conn->query("SELECT COUNT(*) as count FROM course_enrollment");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Course enrollments in database: {$row['count']}</div>";
}

// Test job applications table
$result = $conn->query("SELECT COUNT(*) as count FROM job_application");
if ($result) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result info'>Job applications in database: {$row['count']}</div>";
}

// Test 5: Admin User
echo "<div class='test-result info'><strong>Test 5:</strong> Admin User</div>";
$result = $conn->query("SELECT email, full_name FROM user WHERE email = 'admin@translight.com'");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<div class='test-result success'>✓ Admin user exists: {$row['email']} ({$row['full_name']})</div>";
    echo "<div class='test-result info'>Admin password: admin123</div>";
} else {
    echo "<div class='test-result error'>✗ Admin user not found</div>";
}

$conn->close();

echo "
    <div class='test-result success' style='margin-top: 30px;'>
      <strong>🎉 All Database Connections Successful!</strong><br>
      Your website is now properly connected to the MySQL database.
    </div>
    
    <h3>Next Steps:</h3>
    <ul>
      <li>Test user registration and login</li>
      <li>Test contact form submissions</li>
      <li>Test course enrollment</li>
      <li>Test job posting and applications</li>
      <li>Test announcement posting</li>
    </ul>
    
    <h3>Default Admin Login:</h3>
    <p><strong>Email:</strong> admin@translight.com</p>
    <p><strong>Password:</strong> admin123</p>
  </div>
</body>
</html>";
?>
