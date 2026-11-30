<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();

// Check if user is logged in (you might want to add admin role check here)
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

// Handle announcement posting
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_announcement'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $announcement_message = trim($_POST['message']);

    if (empty($title) || empty($category) || empty($announcement_message)) {
        $message = 'All fields are required.';
        $messageType = 'error';
    } else {
        $conn = getConnection();
        // Insert announcement into database
        $stmt = $conn->prepare("INSERT INTO announcements (title, category, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $title, $category, $announcement_message);

        if ($stmt->execute()) {
            $message = 'Announcement posted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error posting announcement: ' . $conn->error;
            $messageType = 'error';
        }
        $stmt->close();
        $conn->close();
    }
}

// Fetch existing announcements
$conn = getConnection();
$announcements = [];
$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 10");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Trans Light | Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-blue: #00c6ff;
      --accent-teal: #00ffcc;
      --trans-blue: #5BCEFA;
      --trans-pink: #F5A9B8;
      --trans-white: #FFFFFF;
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
    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }
    .card {
      background: var(--glass-bg);
      border-radius: 15px;
      box-shadow: var(--shadow);
      padding: 30px;
      border: 1px solid var(--border-color);
    }
    .card h2 {
      color: var(--primary-blue);
      margin-bottom: 20px;
      font-size: 1.5rem;
      background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #b0c4d4;
      font-weight: 500;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s, box-shadow 0.3s;
      background: #0f172a;
      color: var(--text-light);
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--accent-teal);
      box-shadow: 0 0 0 3px rgba(0, 255, 204, 0.2);
    }
    .form-group textarea {
      min-height: 100px;
      resize: vertical;
    }
    .submit-btn {
      background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1rem;
      font-weight: 500;
      transition: transform 0.2s;
    }
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 198, 255, 0.3);
    }
    .message {
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
      border: 1px solid transparent;
    }
    .message.success {
      background: rgba(0, 255, 204, 0.1);
      border-color: rgba(0, 255, 204, 0.3);
      color: var(--accent-teal);
    }
    .message.error {
      background: rgba(255, 50, 50, 0.1);
      border-color: rgba(255, 50, 50, 0.3);
      color: #ff6666;
    }
    .announcement-item {
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      background: rgba(255,255,255,0.05);
    }
    .announcement-item h3 {
      color: var(--primary-blue);
      margin-bottom: 5px;
      background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .announcement-item .category {
      background: var(--primary-blue);
      color: white;
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      display: inline-block;
      margin-bottom: 10px;
    }
    .announcement-item .date {
      color: #b0c4d4;
      font-size: 0.9rem;
    }
    @media (max-width: 768px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
      .header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
    }

    /* ACCESSIBILITY */
    button:focus,
    a:focus,
    input:focus,
    textarea:focus,
    select:focus {
      outline: 2px solid var(--accent-teal);
      outline-offset: 2px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="welcome">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?: $_SESSION['user_email']); ?> (Admin)
      </div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-grid">
      <!-- Post Announcement Form -->
      <div class="card">
        <h2>Post Announcement</h2>

        <?php if (!empty($message)): ?>
          <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="e.g., Upcoming Community Event" required>
          </div>

          <div class="form-group">
            <label for="category">Category</label>
            <select id="category" name="category" required>
              <option value="">Select Category</option>
              <option value="Event">Event</option>
              <option value="News">News</option>
              <option value="Alert">Alert</option>
              <option value="Update">Update</option>
              <option value="Opportunity">Opportunity</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Share important news or updates..." required></textarea>
          </div>

          <button type="submit" name="post_announcement" class="submit-btn">Publish Announcement</button>
        </form>
      </div>

      <!-- Recent Announcements -->
      <div class="card">
        <h2>Recent Announcements</h2>
        <?php if (empty($announcements)): ?>
          <p style="color: #b0c4d4;">No announcements posted yet.</p>
        <?php else: ?>
          <?php foreach ($announcements as $announcement): ?>
            <div class="announcement-item">
              <h3><?php echo htmlspecialchars($announcement['title']); ?></h3>
              <span class="category"><?php echo htmlspecialchars($announcement['category']); ?></span>
              <p><?php echo htmlspecialchars(substr($announcement['message'], 0, 100)) . (strlen($announcement['message']) > 100 ? '...' : ''); ?></p>
              <div class="date">Posted on: <?php echo date('M d, Y', strtotime($announcement['created_at'])); ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
<?php $conn->close(); ?>
