<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.html');
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "translight";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get job applications
$job_applications_sql = "SELECT * FROM job_applications ORDER BY created_at DESC";
$job_applications_result = $conn->query($job_applications_sql);

// Get course enrollments
$course_enrollments_sql = "SELECT ce.*, c.title as course_title FROM course_enrollments ce JOIN courses c ON ce.course_id = c.id ORDER BY ce.created_at DESC";
$course_enrollments_result = $conn->query($course_enrollments_sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cross Light | Admin - Applications</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #00c6ff;
      --accent-teal: #00ffcc;
      --text-dark: #333;
      --text-light: #fff;
      --bg-light: #f8f9fa;
      --shadow: 0 4px 15px rgba(0,0,0,0.1);
      --bg-dark: #121212;
      --card-bg: #1e1e1e;
      --border-color: #2d3748;
      --glass-bg: rgba(35,42,54,0.92);
    }
    
    html { scroll-behavior: smooth; }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body { background: var(--bg-light); }
    
    .admin-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 20px;
    }
    
    .admin-header {
      background: linear-gradient(135deg, var(--primary-blue), #0f5bd6);
      color: white;
      padding: 40px;
      text-align: center;
      margin-bottom: 30px;
      border-radius: 10px;
    }
    
    .admin-header h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
      background: linear-gradient(90deg, var(--primary-blue), var(--accent-teal));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .admin-nav {
      display: flex;
      gap: 20px;
      justify-content: center;
      margin-bottom: 30px;
    }
    
    .admin-nav a {
      background: var(--primary-blue);
      color: white;
      padding: 12px 24px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s;
    }
    
    .admin-nav a:hover {
      background: var(--accent-teal);
      transform: translateY(-2px);
    }
    
    .section-card {
      background: white;
      border-radius: 10px;
      box-shadow: var(--shadow);
      padding: 20px;
      margin-bottom: 30px;
    }
    
    .section-title {
      font-size: 1.5rem;
      color: var(--primary-blue);
      margin-bottom: 20px;
      border-bottom: 2px solid var(--primary-blue);
      padding-bottom: 10px;
    }
    
    .table-container {
      overflow-x: auto;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
    }
    
    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    
    th {
      background: #f0f0f0;
      font-weight: 600;
      color: var(--text-dark);
    }
    
    tr:hover {
      background: #f8f9fa;
    }
    
    .btn {
      padding: 8px 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      font-weight: 600;
    }
    
    .btn-primary {
      background: var(--primary-blue);
      color: white;
    }
    
    .btn-primary:hover {
      background: var(--accent-teal);
    }
    
    .logout-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      background: #ff4444;
      color: white;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      box-shadow: var(--shadow);
    }
    
    .logout-btn:hover {
      background: #cc0000;
    }
    
    @media (max-width: 768px) {
      .admin-header h1 {
        font-size: 2rem;
      }
      .admin-nav {
        flex-direction: column;
      }
      th, td {
        padding: 8px;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>

      <a href="admin_dashboard_secure.php" class="logout-btn">← Back to Dashboard</a>

  <div class="admin-container">
    <div class="admin-header">
      <h1><i class="fas fa-tachometer-alt"></i> Applications Management</h1>
      <p>View and manage job applications and course enrollments</p>
    </div>

    <div class="admin-nav">
      <a href="#job-applications"><i class="fas fa-briefcase"></i> Job Applications</a>
      <a href="#course-enrollments"><i class="fas fa-graduation-cap"></i> Course Enrollments</a>
    </div>

    <!-- Job Applications Section -->
    <div class="section-card" id="job-applications">
      <h2 class="section-title"><i class="fas fa-briefcase"></i> Job Applications</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Position</th>
              <th>Location</th>
              <th>Experience</th>
              <th>Applied</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($job_applications_result->num_rows > 0): ?>
              <?php while($row = $job_applications_result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['phone']); ?></td>
                  <td><?php echo htmlspecialchars($row['position_applied']); ?></td>
                  <td><?php echo htmlspecialchars($row['location']); ?></td>
                  <td><?php echo $row['experience']; ?> years</td>
                  <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                  <td>
                    <a href="<?php echo $row['resume_path']; ?>" class="btn btn-primary" target="_blank">
                      <i class="fas fa-file-pdf"></i> View Resume
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" style="text-align: center; color: #666;">No job applications found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Course Enrollments Section -->
    <div class="section-card" id="course-enrollments">
      <h2 class="section-title"><i class="fas fa-graduation-cap"></i> Course Enrollments</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Country</th>
              <th>Course</th>
              <th>Current Job</th>
              <th>Enrolled</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($course_enrollments_result->num_rows > 0): ?>
              <?php while($row = $course_enrollments_result->fetch_assoc()): ?>
                <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['phone']); ?></td>
                  <td><?php echo htmlspecialchars($row['country']); ?></td>
                  <td><?php echo htmlspecialchars($row['course_title']); ?></td>
                  <td><?php echo htmlspecialchars($row['current_job']); ?></td>
                  <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="8" style="text-align: center; color: #666;">No course enrollments found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>
</html>