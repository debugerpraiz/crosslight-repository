<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

// Handle job posting
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_job'])) {
    $title = trim($_POST['title']);
    $company = trim($_POST['company']);
    $location = trim($_POST['location']);
    $job_type = trim($_POST['job_type']);
    $salary = trim($_POST['salary']);
    $description = trim($_POST['description']);
    $requirements = trim($_POST['requirements']);

    if (empty($title) || empty($company) || empty($location) || empty($job_type) || empty($description)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO jobs (title, company, location, description, requirements, salary, job_type, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssss", $title, $company, $location, $description, $requirements, $salary, $job_type);

        if ($stmt->execute()) {
            $message = 'Job posted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Error posting job: ' . $conn->error;
            $messageType = 'error';
        }
        $stmt->close();
        $conn->close();
    }
}

// Fetch posted jobs
$conn = getConnection();
$jobs = [];
$result = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Trans Light | Employer Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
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
    .dashboard-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }
    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .card h2 {
      color: #007BFF;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #333;
      font-weight: 500;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #00BFA5;
    }
    .form-group textarea {
      min-height: 100px;
      resize: vertical;
    }
    .submit-btn {
      background: linear-gradient(90deg, #007BFF, #00BFA5);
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
    }
    .message {
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      text-align: center;
    }
    .message.success {
      background: rgba(0, 191, 165, 0.1);
      color: #00bfa5;
      border: 1px solid #00bfa5;
    }
    .message.error {
      background: rgba(255, 68, 68, 0.1);
      color: #ff4444;
      border: 1px solid #ff4444;
    }
    .job-item {
      border: 1px solid #eee;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      background: #f8f9fa;
    }
    .job-item h3 {
      color: #007BFF;
      margin-bottom: 5px;
    }
    .job-item .company {
      color: #00BFA5;
      font-weight: 500;
      margin-bottom: 10px;
    }
    .job-item .meta {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
      flex-wrap: wrap;
    }
    .job-item .meta span {
      background: #e3f0ff;
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      color: #007BFF;
    }
    .job-item .date {
      color: #999;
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
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="welcome">
        Welcome, Employer
      </div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="dashboard-grid">
      <!-- Post Job Form -->
      <div class="card">
        <h2><i class="fas fa-bullhorn"></i> Post a New Job</h2>

        <?php if (!empty($message)): ?>
          <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="form-group">
            <label for="title">Job Title</label>
            <input type="text" id="title" name="title" placeholder="e.g., Software Developer" required>
          </div>

          <div class="form-group">
            <label for="company">Company Name</label>
            <input type="text" id="company" name="company" placeholder="e.g., Tech Corp" required>
          </div>

          <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" placeholder="e.g., Remote, New York" required>
          </div>

          <div class="form-group">
            <label for="job_type">Job Type</label>
            <select id="job_type" name="job_type" required>
              <option value="">Select Job Type</option>
              <option value="Full-time">Full-time</option>
              <option value="Part-time">Part-time</option>
              <option value="Contract">Contract</option>
              <option value="Freelance">Freelance</option>
              <option value="Internship">Internship</option>
            </select>
          </div>

          <div class="form-group">
            <label for="salary">Salary (Optional)</label>
            <input type="text" id="salary" name="salary" placeholder="e.g., $50,000 - $80,000">
          </div>

          <div class="form-group">
            <label for="description">Job Description</label>
            <textarea id="description" name="description" placeholder="Describe the role and responsibilities..." required></textarea>
          </div>

          <div class="form-group">
            <label for="requirements">Requirements</label>
            <textarea id="requirements" name="requirements" placeholder="List required qualifications and skills..."></textarea>
          </div>

          <button type="submit" name="post_job" class="submit-btn">Post Job</button>
        </form>
      </div>

      <!-- Posted Jobs -->
      <div class="card">
        <h2><i class="fas fa-list"></i> Your Posted Jobs</h2>
        <?php if (empty($jobs)): ?>
          <p style="color: #666; text-align: center; padding: 20px;">You haven't posted any jobs yet.</p>
        <?php else: ?>
          <?php foreach ($jobs as $job): ?>
            <div class="job-item">
              <h3><?php echo htmlspecialchars($job['title']); ?></h3>
              <div class="company"><i class="fas fa-building"></i> <?php echo htmlspecialchars($job['company']); ?></div>
              <div class="meta">
                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
                <span><i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
                <?php if ($job['salary']): ?>
                  <span><i class="fas fa-dollar-sign"></i> <?php echo htmlspecialchars($job['salary']); ?></span>
                <?php endif; ?>
              </div>
              <div class="date">Posted on: <?php echo date('M d, Y', strtotime($job['created_at'])); ?></div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>