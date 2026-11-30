<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Handle enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll_course'])) {
    if (!$isLoggedIn) {
        header('Location: login.html');
        exit();
    }

    $course_id = (int)$_POST['course_id'];
    $user_id = $_SESSION['user_id'];

    $conn = getConnection();
    // Check if already enrolled
    $stmt = $conn->prepare("SELECT id FROM course_enrollment WHERE user_id = ? AND course_id = ?");
    $stmt->bind_param("ii", $user_id, $course_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Enroll the user
        $stmt = $conn->prepare("INSERT INTO course_enrollment (user_id, course_id, enrolled_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $user_id, $course_id);
        $stmt->execute();
        $enrollment_message = "Successfully enrolled in the course!";
    } else {
        $enrollment_message = "You are already enrolled in this course.";
    }
    $stmt->close();
    $conn->close();
}

// Fetch courses from database
$conn = getConnection();
$courses = [];
$result = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trans Light | Courses</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    /* CSS Variables for consistent theming */
    :root {
      --primary-blue: #007BFF;
      --accent-teal: #00BFA5;
      --text-dark: #333;
      --text-light: #fff;
      --bg-light: #f8f9fa;
      --shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* Smooth scrolling and box-sizing reset */
    html { scroll-behavior: smooth; }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
    body {
      background: linear-gradient(120deg, #f8fafc 60%, #e3f0ff 100%);
      font-family: 'Roboto', sans-serif;
      overflow-x: hidden;
    }
    .page-wrapper { min-height: 100vh; display: flex; flex-direction: column; }

    /* NAVIGATION */
    .center-nav {
      position: sticky;
      top: 0;
      display: flex;
      justify-content: center;
      gap: 20px;
      background: rgba(255,255,255,0.97);
      padding: 10px 0;
      box-shadow: 0 2px 12px rgba(0,123,255,0.07);
      border-radius: 0 0 1.2rem 1.2rem;
      z-index: 100;
    }
    .center-nav a {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-decoration: none;
      color: var(--primary-blue);
      transition: color 0.3s, transform 0.3s;
    }
    .center-nav a:hover {
      color: var(--accent-teal);
      transform: scale(1.1);
    }
    .center-nav i { font-size: 1.5rem; }
    .center-nav span { font-size: 0.8rem; }

    /* Navigation Highlight */
    .highlight-nav {
      background: var(--accent-teal) !important;
      color: white !important;
      border-radius: 50px;
      padding: 10px 15px;
    }
    .highlight-nav:hover {
      background: #008f7a !important;
    }
    .nav-links a.active {
      font-weight: bold;
      color: var(--accent-teal) !important;
      border-bottom: 2px solid var(--accent-teal);
    }

    /* Mobile Navigation */
    .nav-container {
      width: 100%;
      display: flex;
      justify-content: center;
      position: relative;
    }
    .hamburger {
      display: none;
      background: none;
      border: none;
      color: var(--primary-blue);
      font-size: 1.8rem;
      cursor: pointer;
      padding: 10px;
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 101;
    }
    .nav-links {
      display: flex;
      gap: 20px;
    }
    .nav-links.active {
      display: flex;
      flex-direction: column;
      position: absolute;
      top: 60px;
      left: 0;
      width: 100%;
      background: rgba(255,255,255,0.97);
      padding: 20px 0;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      z-index: 100;
      border-radius: 0 0 1rem 1rem;
    }

    /* COURSES HERO SECTION */
    .courses-hero {
      background: linear-gradient(120deg, #e3f0ff 60%, #f8fafc 100%);
      border-radius: 1.5rem;
      box-shadow: 0 4px 32px rgba(0,123,255,0.07);
      margin: 2rem;
      padding: 2.5rem 1rem 1.5rem 1rem;
      text-align: center;
      position: relative;
    }
    @media (max-width: 768px) {
      .courses-hero {
        margin: 2rem 1rem;
      }
    }
    .courses-hero img {
      width: 70px;
      height: 70px;
      margin-bottom: 0.5rem;
      box-shadow: 0 2px 8px rgba(0,123,255,0.08);
      border-radius: 50%;
    }
    .courses-hero h1 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      background: linear-gradient(90deg, #00bfa5 30%, #007bff 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: transparent;
      display: inline-block;
    }
    .courses-hero p {
      font-size: 1.2rem;
      color: #444;
      margin-bottom: 1.2rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    .courses-hero span {
      font-weight: 900;
    }

    /* COURSES LIST SECTION */
    .courses-list {
      padding: 40px 20px;
      background: transparent;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2rem;
      margin: 0 auto;
      max-width: 1200px;
    }
    .course-item {
      background: rgba(255,255,255,0.97);
      border-radius: 1.2rem;
      box-shadow: 0 2px 16px rgba(0,123,255,0.08);
      padding: 2rem 1.2rem 2.5rem 1.2rem;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
      width: 270px;
      min-width: 220px;
      max-width: 320px;
      flex: 1;
    }
    .course-item:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 8px 32px rgba(0,123,255,0.13);
    }
    .course-item i {
      font-size: 2.5rem;
      color: #007bff;
      margin-bottom: 1rem;
    }
    .course-item h2 {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
      color: var(--primary-blue);
    }
    .course-item p {
      font-size: 1rem;
      margin-bottom: 1rem;
      color: #666;
      min-height: 48px;
    }

    /* BUTTON STYLES */
    .cta-button {
      margin-top: 1rem;
      width: 100%;
      font-size: 1.1rem;
      padding: 0.8rem 0;
      border-radius: 2rem;
      background: linear-gradient(90deg, #00bfa5 30%, #007bff 100%);
      color: #fff;
      border: none;
      transition: background 0.3s, transform 0.2s;
      box-shadow: 0 2px 8px rgba(0,191,165,0.09);
      font-weight: 500;
      cursor: pointer;
      display: inline-block;
      text-decoration: none;
      text-align: center;
    }
    .cta-button:hover {
      background: linear-gradient(90deg, #007bff 30%, #00bfa5 100%);
      transform: translateY(-3px) scale(1.04);
    }

    /* MESSAGE STYLES */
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
    .message.info {
      background: rgba(0, 123, 255, 0.1);
      color: #007bff;
      border: 1px solid #007bff;
    }

    /* FOOTER */
    .footer {
      margin-top: 2rem;
      background: rgba(255,255,255,0.97);
      border-radius: 1.2rem 1.2rem 0 0;
      box-shadow: 0 -2px 12px rgba(0,123,255,0.07);
      padding-top: 20px;
    }
    .footer-content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 2rem;
      padding: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }
    .footer-brand h3 {
      margin-bottom: 0.3rem;
      font-size: 1.8rem;
      color: var(--primary-blue);
    }
    .footer-brand p {
      margin: 0;
      color: #666;
    }
    .footer-contact p {
      margin: 0.2rem 0;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #666;
    }
    .footer-socials {
      display: flex;
      gap: 1rem;
    }
    .footer-socials a {
      color: var(--primary-blue);
      font-size: 1.3rem;
      transition: color 0.2s, transform 0.2s;
    }
    .footer-socials a:hover {
      color: var(--accent-teal);
      transform: scale(1.2) rotate(-8deg);
    }
    .footer-bottom {
      text-align: center;
      padding: 1rem 0 0 0;
      border-top: 1px solid rgba(0,0,0,0.1);
      margin-top: 20px;
      font-size: 0.9rem;
      color: #666;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 900px) {
      .courses-list {
        gap: 1rem;
        padding: 40px 10px;
      }
      .course-item {
        width: 90vw;
        max-width: 350px;
      }
      .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
      }
    }

    @media (max-width: 768px) {
      /* Hamburger Menu */
      .hamburger { display: block; }
      .nav-links {
        display: none;
        flex-direction: column;
        gap: 15px;
        align-items: center;
      }

      .courses-hero h1 {
        font-size: 1.8rem;
      }
      .courses-hero p {
        font-size: 1rem;
        padding: 0 10px;
      }
    }

    @media (max-width: 600px) {
      .courses-hero h1 {
        font-size: 1.5rem;
      }
      .courses-list {
        flex-direction: column;
        align-items: center;
      }
      .course-item {
        width: 90%;
        max-width: none;
      }
      .footer-content {
        padding: 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .courses-hero {
        margin: 1rem;
        padding: 2rem 0.5rem 1rem 0.5rem;
      }
      .courses-hero h1 {
        font-size: 1.3rem;
      }
      .course-item {
        padding: 1.5rem 1rem 2rem 1rem;
      }
    }

    /* Accessibility: Focus Styles */
    button:focus,
    a:focus,
    .cta-button:focus {
      outline: 2px solid var(--accent-teal);
      outline-offset: 2px;
    }
  </style>
</head>
<body>

<div class="page-wrapper">

  <!-- STICKY NAV -->
 <nav class="center-nav sticky" aria-label="Main Navigation">
    <div class="nav-container">
      <!-- Hamburger Toggle -->
      <button class="hamburger" aria-label="Toggle Menu" tabindex="0">
        <i class="fas fa-bars"></i>
      </button>

      <!-- Nav Links -->
      <div class="nav-links">
        <a href="index.php"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="about.html"><i class="fas fa-info-circle"></i><span>About</span></a>
        <a href="services.html"><i class="fas fa-briefcase"></i><span>Services</span></a>
        <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>Courses</span></a>
        <a href="jobs.php"><i class="fas fa-search"></i><span>Find Jobs</span></a>
        <a href="interpreters.php"><i class="fas fa-language"></i><span>Interpreters</span></a>
        <a href="contact.php"><i class="fas fa-envelope"></i><span>Contact</span></a>
        <?php if ($isLoggedIn): ?>
          <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
          <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        <?php else: ?>
          <a href="signup.html"><i class="fas fa-user-plus"></i><span>Sign Up</span></a>
          <a href="login.html"><i class="fas fa-lock"></i><span>Login</span></a>
        <?php endif; ?>
        <a href="employer-dashboard.php" class="highlight-nav"><i class="fas fa-bullhorn"></i><span>Post a Job</span></a>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="courses-hero">
    <img src="2logo.png" alt="Trans Light Logo">
    <h1>Our Training <span>Courses</span></h1>
    <p>
      Boost your skills with our <span style="color:#00bfa5;font-weight:600;">online programs</span> and <span style="color:#007bff;font-weight:600;">global certifications</span>.
    </p>
  </section>

  <?php if (isset($enrollment_message)): ?>
    <div class="message <?php echo strpos($enrollment_message, 'Successfully') !== false ? 'success' : 'info'; ?>">
      <?php echo htmlspecialchars($enrollment_message); ?>
    </div>
  <?php endif; ?>

  <!-- COURSES LIST -->
  <section class="courses-list">
    <?php if (empty($courses)): ?>
      <div class="course-item">
        <i class="fas fa-info-circle"></i>
        <h2>No Courses Available</h2>
        <p>Courses will be available soon. Please check back later.</p>
      </div>
    <?php else: ?>
      <?php foreach ($courses as $course): ?>
        <div class="course-item">
          <i class="fas fa-<?php echo htmlspecialchars($course['icon'] ?? 'book-open'); ?>"></i>
          <h2><?php echo htmlspecialchars($course['title']); ?></h2>
          <p><?php echo htmlspecialchars($course['description']); ?></p>
          <?php if ($isLoggedIn): ?>
            <form method="POST" style="margin: 0;">
              <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
              <button type="submit" name="enroll_course" class="cta-button">Enroll Now</button>
            </form>
          <?php else: ?>
            <a href="login.html" class="cta-button">Login to Enroll</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-brand">
        <h3>Trans Light</h3>
        <p>Global HR & Professional Services Platform</p>
      </div>
      <div class="footer-contact">
        <p><i class="fas fa-envelope"></i> translight@gmail.com</p>
        <p><i class="fas fa-phone"></i> +234 000 000 0000</p>
      </div>
      <div class="footer-socials">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
    <div class="footer-bottom">
      © 2026 Trans Light. All Rights Reserved.
    </div>
  </footer>

</div>

<script>
  // Hamburger Menu Toggle
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');

  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    hamburger.querySelector('i').classList.toggle('fa-bars');
    hamburger.querySelector('i').classList.toggle('fa-times');
  });

  // Close menu when link clicked (mobile)
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('active');
      hamburger.querySelector('i').classList.replace('fa-times', 'fa-bars');
    });
  });

  // Highlight Active Page
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a').forEach(link => {
    if (link.getAttribute('href') === currentPage) {
      link.classList.add('active');
    }
  });
</script>

</body>
</html>
<?php $conn->close(); ?>
