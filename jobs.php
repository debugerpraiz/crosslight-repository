<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Handle job application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_job'])) {
    if (!$isLoggedIn) {
        header('Location: login.html');
        exit();
    }

    $job_id = (int)$_POST['job_id'];
    $user_id = $_SESSION['user_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $resume = trim($_POST['resume']);
    $cover_letter = trim($_POST['cover_letter']);

    $errors = [];

    if (empty($full_name)) {
        $errors['full_name'] = 'Full name is required';
    }
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }
    if (empty($resume)) {
        $errors['resume'] = 'Resume is required';
    }

    if (empty($errors)) {
        $conn = getConnection();
        
        // Check if already applied
        $stmt = $conn->prepare("SELECT id FROM job_application WHERE user_id = ? AND job_id = ?");
        $stmt->bind_param("ii", $user_id, $job_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            // Apply for job
            $stmt = $conn->prepare("INSERT INTO job_application (job_id, user_id, full_name, email, phone, resume, cover_letter, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("iisssss", $job_id, $user_id, $full_name, $email, $phone, $resume, $cover_letter);

            if ($stmt->execute()) {
                $application_message = "Successfully applied for the job!";
            } else {
                $application_message = "Error applying for job: " . $conn->error;
            }
        } else {
            $application_message = "You have already applied for this job.";
        }
        
        $stmt->close();
        $conn->close();
    } else {
        $application_message = "Please fill in all required fields.";
    }
}

// Fetch jobs from database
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trans Light | Find Jobs</title>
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
      max-width: 1200px;
      margin: 0 auto;
    }
    .header {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      text-align: center;
    }
    .header h1 {
      color: #007BFF;
      margin-bottom: 10px;
    }
    .header p {
      color: #666;
      font-size: 1.1rem;
    }
    .jobs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }
    .job-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      padding: 25px;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .job-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .job-title {
      color: #007BFF;
      font-size: 1.3rem;
      margin-bottom: 5px;
      font-weight: 600;
    }
    .job-company {
      color: #00BFA5;
      font-weight: 500;
      margin-bottom: 10px;
    }
    .job-meta {
      display: flex;
      gap: 15px;
      margin-bottom: 15px;
      flex-wrap: wrap;
    }
    .job-meta span {
      background: #f8f9fa;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.85rem;
      color: #666;
    }
    .job-description {
      color: #666;
      line-height: 1.6;
      margin-bottom: 20px;
    }
    .job-actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .btn {
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s;
      border: none;
      cursor: pointer;
    }
    .btn-primary {
      background: #007BFF;
      color: white;
    }
    .btn-primary:hover {
      background: #0056b3;
    }
    .btn-secondary {
      background: #00BFA5;
      color: white;
    }
    .btn-secondary:hover {
      background: #008f7a;
    }
    .btn:disabled {
      background: #ccc;
      cursor: not-allowed;
      opacity: 0.6;
    }
    .message {
      padding: 15px;
      border-radius: 8px;
      margin: 20px auto;
      max-width: 600px;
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
    .no-jobs {
      text-align: center;
      padding: 40px;
      color: #666;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
      .job-meta {
        flex-direction: column;
        gap: 5px;
      }
      .job-actions {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1><i class="fas fa-search"></i> Find Your Dream Job</h1>
      <p>Explore opportunities with top employers worldwide</p>
    </div>

    <?php if (isset($application_message)): ?>
      <div class="message <?php echo strpos($application_message, 'Successfully') !== false ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($application_message); ?>
      </div>
    <?php endif; ?>

    <div class="jobs-grid">
      <?php if (empty($jobs)): ?>
        <div class="no-jobs">
          <i class="fas fa-search fa-3x" style="color: #007BFF; margin-bottom: 15px;"></i>
          <h3>No Jobs Available</h3>
          <p>Check back later for new opportunities, or <a href="employer-dashboard.php" style="color: #007BFF;">post a job</a> if you're an employer.</p>
        </div>
      <?php else: ?>
        <?php foreach ($jobs as $job): ?>
          <div class="job-card">
            <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
            <div class="job-company">
              <i class="fas fa-building"></i> <?php echo htmlspecialchars($job['company']); ?>
            </div>
            <div class="job-meta">
              <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></span>
              <span><i class="fas fa-briefcase"></i> <?php echo htmlspecialchars($job['job_type']); ?></span>
              <?php if ($job['salary']): ?>
                <span><i class="fas fa-dollar-sign"></i> <?php echo htmlspecialchars($job['salary']); ?></span>
              <?php endif; ?>
            </div>
            <div class="job-description">
              <?php echo htmlspecialchars(substr($job['description'], 0, 200)) . (strlen($job['description']) > 200 ? '...' : ''); ?>
            </div>
            <div class="job-actions">
              <?php if ($isLoggedIn): ?>
                <button class="btn btn-primary" onclick="showApplicationForm(<?php echo $job['id']; ?>)">
                  <i class="fas fa-paper-plane"></i> Apply Now
                </button>
              <?php else: ?>
                <a href="login.html" class="btn btn-primary">
                  <i class="fas fa-sign-in-alt"></i> Login to Apply
                </a>
              <?php endif; ?>
              <button class="btn btn-secondary" onclick="showJobDetails(<?php echo $job['id']; ?>)">
                <i class="fas fa-info-circle"></i> View Details
              </button>
            </div>
          </div>

          <!-- Application Modal -->
          <div id="modal-<?php echo $job['id']; ?>" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
            <div style="background: white; margin: 50px auto; padding: 30px; border-radius: 10px; max-width: 600px; max-height: 80vh; overflow-y: auto;">
              <h3>Apply for <?php echo htmlspecialchars($job['title']); ?></h3>
              <form method="POST" style="display: grid; gap: 15px;">
                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                <div>
                  <label>Full Name</label>
                  <input type="text" name="full_name" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                  <label>Email</label>
                  <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                  <label>Phone</label>
                  <input type="tel" name="phone" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div>
                  <label>Resume (Link or Text)</label>
                  <textarea name="resume" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; min-height: 100px;"></textarea>
                </div>
                <div>
                  <label>Cover Letter</label>
                  <textarea name="cover_letter" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; min-height: 100px;"></textarea>
                </div>
                <div style="display: flex; gap: 10px;">
                  <button type="submit" name="apply_job" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Application
                  </button>
                  <button type="button" onclick="hideApplicationForm(<?php echo $job['id']; ?>)" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Job Details Modal -->
          <div id="details-<?php echo $job['id']; ?>" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
            <div style="background: white; margin: 50px auto; padding: 30px; border-radius: 10px; max-width: 800px; max-height: 80vh; overflow-y: auto;">
              <h2><?php echo htmlspecialchars($job['title']); ?></h2>
              <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company']); ?></p>
              <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
              <p><strong>Job Type:</strong> <?php echo htmlspecialchars($job['job_type']); ?></p>
              <?php if ($job['salary']): ?>
                <p><strong>Salary:</strong> <?php echo htmlspecialchars($job['salary']); ?></p>
              <?php endif; ?>
              <h3>Description</h3>
              <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
              <?php if ($job['requirements']): ?>
                <h3>Requirements</h3>
                <p><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>
              <?php endif; ?>
              <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button onclick="hideJobDetails(<?php echo $job['id']; ?>)" class="btn btn-secondary">
                  <i class="fas fa-times"></i> Close
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function showApplicationForm(jobId) {
      document.getElementById('modal-' + jobId).style.display = 'block';
    }
    
    function hideApplicationForm(jobId) {
      document.getElementById('modal-' + jobId).style.display = 'none';
    }
    
    function showJobDetails(jobId) {
      document.getElementById('details-' + jobId).style.display = 'block';
    }
    
    function hideJobDetails(jobId) {
      document.getElementById('details-' + jobId).style.display = 'none';
    }
    
    // Close modals when clicking outside
    window.onclick = function(event) {
      const modals = document.querySelectorAll('[id^="modal-"], [id^="details-"]');
      modals.forEach(modal => {
        if (event.target === modal) {
          modal.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>