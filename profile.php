<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.html");
    exit();
}

// Fetch user info from DB
$conn = getConnection();
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT email, full_name, created_at FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Fetch enrolled courses
$enrolled_courses = [];
$stmt = $conn->prepare("SELECT c.title, c.description FROM courses c 
                       JOIN course_enrollment ce ON c.id = ce.course_id 
                       WHERE ce.user_id = ? ORDER BY ce.enrolled_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $enrolled_courses[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trans Light | Profile</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 20px;
      background: linear-gradient(120deg, #f8fafc 60%, #e3f0ff 100%);
      min-height: 100vh;
    }
    .container {
      max-width: 800px;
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
      color: #007BFF;
      font-size: 1.5rem;
      font-weight: 600;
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
    }
    .profile-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px;
      margin-bottom: 30px;
    }
    .profile-card h2 {
      color: #007BFF;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }
    .profile-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }
    .info-item {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      border-left: 4px solid #007BFF;
    }
    .info-item h3 {
      color: #666;
      font-size: 0.9rem;
      margin-bottom: 5px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .info-item p {
      color: #333;
      font-size: 1.1rem;
      font-weight: 500;
    }
    .courses-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .courses-card h2 {
      color: #007BFF;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }
    .course-item {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      border-left: 4px solid #00BFA5;
    }
    .course-item h3 {
      color: #007BFF;
      margin-bottom: 5px;
    }
    .course-item p {
      color: #666;
      font-size: 0.9rem;
    }
    .nav-links {
      display: flex;
      gap: 15px;
      margin-bottom: 20px;
    }
    .nav-links a {
      background: #007BFF;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
    }
    .nav-links a:hover {
      background: #0056b3;
    }
    @media (max-width: 768px) {
      .profile-info {
        grid-template-columns: 1fr;
      }
      .header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="welcome">
        Welcome, <?php echo htmlspecialchars($user['full_name'] ?: $user['email']); ?>
      </div>
      <div class="nav-links">
        <a href="courses.php"><i class="fas fa-graduation-cap"></i> Browse Courses</a>
        <a href="jobs.php"><i class="fas fa-search"></i> Find Jobs</a>
      </div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="profile-card">
      <h2><i class="fas fa-user"></i> Profile Information</h2>
      <div class="profile-info">
        <div class="info-item">
          <h3>Email</h3>
          <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        <div class="info-item">
          <h3>Full Name</h3>
          <p><?php echo htmlspecialchars($user['full_name'] ?: 'Not provided'); ?></p>
        </div>
        <div class="info-item">
          <h3>Member Since</h3>
          <p><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
        </div>
        <div class="info-item">
          <h3>Status</h3>
          <p><span style="color: #00bfa5; font-weight: bold;">Active User</span></p>
        </div>
      </div>
    </div>

    <div class="courses-card">
      <h2><i class="fas fa-graduation-cap"></i> Enrolled Courses</h2>
      <?php if (empty($enrolled_courses)): ?>
        <p style="color: #666; text-align: center; padding: 20px;">You haven't enrolled in any courses yet. <a href="courses.php" style="color: #007BFF; text-decoration: none;">Browse our courses</a> to get started!</p>
      <?php else: ?>
        <?php foreach ($enrolled_courses as $course): ?>
          <div class="course-item">
            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
