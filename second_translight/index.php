<?php

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

// Check session expiration
if (isset($_SESSION['session_expire']) && time() > $_SESSION['session_expire']) {
    session_destroy();
    header('Location: login.html');
    exit();
}

// Refresh session expiration
$_SESSION['session_expire'] = time() + 3600;

// Get dynamic user count
$conn = getConnection();
$userCount = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM user");
if ($result) {
    $row = $result->fetch_assoc();
    $userCount = $row['total'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trans Light | Dashboard</title>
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
            margin: 0;
            padding: 20px;
            background: linear-gradient(120deg, #f8fafc 60%, #e3f0ff 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome {
            color: var(--primary-blue);
            font-size: 1.5rem;
            font-weight: 600;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .logout-btn {
            background: #ff4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .logout-btn:hover {
            background: #ff6666;
            transform: translateY(-2px);
        }
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background: var(--glass-bg);
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: center;
            border: 1px solid var(--border-color);
        }
        .card h3 {
            color: #b0c4d4;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .card p {
            color: #666;
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-blue);
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="welcome">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?: $_SESSION['user_email']); ?>!
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $userCount; ?></p>
            </div>
            <div class="card">
                <h3>Revenue</h3>
                <p>$45,678</p>
            </div>
            <div class="card">
                <h3>Projects</h3>
                <p>89</p>
            </div>
            <div class="card">
                <h3>Active Now</h3>
                <p>42</p>
            </div>
        </div>
    </div>
</body>
</html>
