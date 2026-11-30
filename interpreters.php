<?php
require_once 'config.php';

if (!isset($_SESSION)) session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_interpreter'])) {
    if (!$isLoggedIn) {
        header('Location: login.html');
        exit();
    }

    $interpreter_name = trim($_POST['interpreter_name']);
    $languages = trim($_POST['languages']);
    $service_type = trim($_POST['service_type']);
    $user_id = $_SESSION['user_id'];

    $conn = getConnection();
    // Insert booking into interpreter_bookings table
    $stmt = $conn->prepare("INSERT INTO interpreter_bookings (user_id, interpreter_name, languages, service_type, booking_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isss", $user_id, $interpreter_name, $languages, $service_type);

    if ($stmt->execute()) {
        $booking_message = "Interpreter booking request submitted successfully! We will contact you within 24 hours.";
    } else {
        $booking_message = "Failed to submit booking request. Please try again.";
    }
    $stmt->close();
    $conn->close();
}

// Static interpreters data (in a real app, this would come from database)
$interpreters = [
    [
        'name' => 'Maria Gomez',
        'icon' => 'fas fa-user-tie',
        'languages' => 'Spanish, English, French',
        'rating' => 5,
        'specialization' => 'Business and legal interpretation',
        'experience' => '8+ years experience'
    ],
    [
        'name' => 'Kenji Tanaka',
        'icon' => 'fas fa-user-graduate',
        'languages' => 'Japanese, English',
        'rating' => 4,
        'specialization' => 'Technical and medical translation',
        'experience' => '6+ years experience'
    ],
    [
        'name' => 'Fatima Al-Sayed',
        'icon' => 'fas fa-user-nurse',
        'languages' => 'Arabic, English, French',
        'rating' => 5,
        'specialization' => 'Medical and conference interpretation',
        'experience' => '10+ years experience'
    ],
    [
        'name' => 'Jean Dupont',
        'icon' => 'fas fa-user',
        'languages' => 'French, English, German',
        'rating' => 4,
        'specialization' => 'Legal and academic translation',
        'experience' => '7+ years experience'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trans Light | Interpreters & Translators</title>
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
    body { overflow-x: hidden; background: var(--bg-light); }
    .page-wrapper { min-height: 100vh; display: flex; flex-direction: column; }

    /* NAVIGATION */
    .center-nav {
      position: sticky;
      top: 0;
      display: flex;
      justify-content: center;
      gap: 20px;
      background: var(--text-light);
      padding: 10px 0;
      box-shadow: var(--shadow);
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
    .center-nav a.active {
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
      background: white;
      padding: 20px 0;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      z-index: 100;
    }

    /* INTERPRETERS HERO SECTION */
    .interpreters-hero {
      background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
      color: #fff;
      padding: 60px 20px 40px 20px;
      text-align: center;
    }
    .interpreters-hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      font-weight: 700;
    }
    .interpreters-hero p {
      font-size: 1.3rem;
      max-width: 700px;
      margin: 0 auto 30px auto;
      line-height: 1.6;
    }
    .interpreters-cta {
      margin-top: 30px;
    }

    /* BUTTON STYLES */
    .cta-button {
      display: inline-block;
      background: var(--accent-teal);
      color: white;
      padding: 12px 24px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s, transform 0.3s;
      border: none;
      cursor: pointer;
      text-align: center;
      font-size: 1rem;
    }
    .cta-button:hover {
      background: #008f7a;
      transform: translateY(-3px);
    }
    .cta-button.primary { background: var(--accent-teal); }
    .cta-button.secondary {
      background: transparent;
      border: 2px solid white;
      color: white;
    }
    .cta-button.secondary:hover {
      background: white;
      color: var(--primary-blue);
    }
    .cta-button.small {
      padding: 8px 24px;
      font-size: 1rem;
    }

    /* INTERPRETERS LIST SECTION */
    .interpreters-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 20px;
    }
    .interpreter-card {
      background: #fff;
      color: #222;
      border-radius: 14px;
      box-shadow: var(--shadow);
      padding: 32px 24px 24px 24px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
      position: relative;
    }
    .interpreter-card:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 16px 40px rgba(0,191,165,0.13);
    }
    .interpreter-card i {
      font-size: 2.5rem;
      color: var(--accent-teal);
      margin-bottom: 18px;
    }
    .interpreter-card h3 {
      margin-bottom: 10px;
      color: var(--primary-blue);
      font-size: 1.4rem;
    }
    .interpreter-card .languages {
      font-size: 1.1rem;
      color: #009688;
      margin-bottom: 10px;
      font-weight: 500;
    }
    .interpreter-card .rating {
      color: #FFD700;
      margin-bottom: 10px;
      font-size: 1.1rem;
    }
    .interpreter-card p {
      font-size: 1rem;
      margin-bottom: 18px;
      color: #666;
      line-height: 1.5;
    }
    .interpreter-card .cta-button {
      margin-top: 10px;
    }

    /* BOOKING MODAL */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    .modal-content {
      background-color: #fefefe;
      margin: 15% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 90%;
      max-width: 500px;
      border-radius: 10px;
    }
    .close {
      color: #aaa;
      float: right;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }
    .close:hover {
      color: black;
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
    .message.error {
      background: rgba(255, 68, 68, 0.1);
      color: #ff4444;
      border: 1px solid #ff4444;
    }

    /* FOOTER */
    .footer {
      background: var(--primary-blue);
      color: var(--text-light);
      padding: 40px 20px;
      margin-top: auto;
    }
    .footer-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      max-width: 1200px;
      margin: 0 auto;
    }
    .footer-brand h3 {
      font-size: 1.8rem;
      margin-bottom: 10px;
    }
    .footer-brand p {
      margin: 0;
      color: rgba(255,255,255,0.9);
    }
    .footer-contact p {
      margin: 10px 0;
      display: flex;
      align-items: center;
      gap: 10px;
      color: rgba(255,255,255,0.9);
    }
    .footer-socials {
      display: flex;
      gap: 15px;
    }
    .footer-socials a {
      color: var(--text-light);
      font-size: 1.3rem;
      transition: color 0.2s, transform 0.2s;
    }
    .footer-socials a:hover {
      color: var(--accent-teal);
      transform: scale(1.2) rotate(-8deg);
    }
    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      font-size: 0.9rem;
      padding-top: 20px;
      border-top: 1px solid rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.8);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      /* Hamburger Menu */
      .hamburger { display: block; }
      .nav-links {
        display: none;
        flex-direction: column;
        gap: 15px;
        align-items: center;
      }

      /* Interpreters Hero */
      .interpreters-hero h1 {
        font-size: 2rem;
      }
      .interpreters-hero p {
        font-size: 1.1rem;
        padding: 0 10px;
      }

      /* Interpreters List */
      .interpreters-list {
        grid-template-columns: 1fr;
        padding: 30px 10px;
        gap: 20px;
      }
      .interpreter-card {
        padding: 25px 20px;
      }
      .interpreters-cta {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
      }
      .interpreters-cta .cta-button.secondary {
        margin-left: 0;
      }

      /* Footer */
      .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 20px;
      }
      .footer-contact p {
        justify-content: center;
      }
    }

    @media (max-width: 600px) {
      .interpreters-hero {
        padding: 40px 15px 30px 15px;
      }
      .interpreters-list {
        padding: 20px 10px;
      }
    }

    @media (max-width: 480px) {
      .interpreters-hero h1 {
        font-size: 1.8rem;
      }
      .interpreters-hero p {
        font-size: 1rem;
      }
      .interpreter-card {
        padding: 20px 15px;
      }
      .interpreter-card i {
        font-size: 2rem;
      }
      .interpreter-card h3 {
        font-size: 1.2rem;
      }
      .cta-button {
        padding: 10px 20px;
        font-size: 0.9rem;
      }
    }

    /* Accessibility: Focus Styles */
    button:focus,
    a:focus {
      outline: 2px solid var(--accent-teal);
      outline-offset: 2px;
    }
  </style>
</head>
<body>
<div class="page-wrapper">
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

  <section class="interpreters-hero">
    <h1>Professional Interpreters & Translators</h1>
    <p>Break language barriers and connect globally with our certified interpreters and translators. We offer real-time interpretation, document translation, and localization in 50+ languages for business, legal, medical, and more.</p>
    <div class="interpreters-cta">
      <a href="contact.php" class="cta-button primary">Request an Interpreter</a>
      <a href="signup.html" class="cta-button secondary" style="margin-left:15px;">Join as Interpreter</a>
    </div>
  </section>

  <?php if (isset($booking_message)): ?>
    <div class="message <?php echo strpos($booking_message, 'successfully') !== false ? 'success' : 'error'; ?>" style="margin: 20px auto; max-width: 600px; padding: 15px; border-radius: 8px; text-align: center;">
      <?php echo htmlspecialchars($booking_message); ?>
    </div>
  <?php endif; ?>

  <section class="interpreters-list">
    <?php foreach ($interpreters as $interpreter): ?>
      <div class="interpreter-card">
        <i class="<?php echo htmlspecialchars($interpreter['icon']); ?>"></i>
        <h3><?php echo htmlspecialchars($interpreter['name']); ?></h3>
        <div class="languages"><?php echo htmlspecialchars($interpreter['languages']); ?></div>
        <div class="rating"><?php echo str_repeat('★', $interpreter['rating']) . str_repeat('☆', 5 - $interpreter['rating']); ?></div>
        <p><?php echo htmlspecialchars($interpreter['specialization']); ?>. <?php echo htmlspecialchars($interpreter['experience']); ?>.</p>
        <?php if ($isLoggedIn): ?>
          <button onclick="openBookingModal('<?php echo htmlspecialchars($interpreter['name']); ?>', '<?php echo htmlspecialchars($interpreter['languages']); ?>')" class="cta-button small">Book Now</button>
        <?php else: ?>
          <a href="login.html" class="cta-button small">Login to Book</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- Booking Modal -->
  <div id="bookingModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeBookingModal()">&times;</span>
      <h2>Book Interpreter</h2>
      <form method="POST">
        <input type="hidden" name="interpreter_name" id="modalInterpreterName">
        <input type="hidden" name="languages" id="modalLanguages">

        <label for="service_type">Service Type:</label><br>
        <select name="service_type" id="service_type" required style="width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px;">
          <option value="">Select Service Type</option>
          <option value="interpretation">Real-time Interpretation</option>
          <option value="translation">Document Translation</option>
          <option value="localization">Website/App Localization</option>
          <option value="conference">Conference Interpretation</option>
          <option value="other">Other</option>
        </select><br>

        <button type="submit" name="book_interpreter" class="cta-button" style="width: 100%;">Submit Booking Request</button>
      </form>
    </div>
  </div>

  <footer class="footer">
    <div class="footer-content">
      <div class="footer-brand">
        <h3>Trans Light</h3>
        <p>Global HR & Professional Services Platform</p>
      </div>
      <div class="footer-contact">
        <p><i class="fas fa-envelope"></i> translight@gmail.com</p>
        <p><i class="fas fa-phone"></i> +234 000 000 0000</p>
        <p><i class="fas fa-shield-alt"></i> Secure & Encrypted Platform</p>
      </div>
      <div class="footer-socials">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="mailto:translight@gmail.com"><i class="fas fa-envelope"></i></a>
      </div>
    </div>
    <div class="footer-bottom">
      © <span id="year"></span> Trans Light. All Rights Reserved. | Secured by Industry Standards
    </div>
  </footer>
</div>

<script>
  // Hamburger Menu
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    hamburger.querySelector('i').classList.toggle('fa-bars');
    hamburger.querySelector('i').classList.toggle('fa-times');
  });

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

  // Set year in footer
  document.getElementById('year').textContent = new Date().getFullYear();

  // Modal functions
  function openBookingModal(interpreterName, languages) {
    document.getElementById('modalInterpreterName').value = interpreterName;
    document.getElementById('modalLanguages').value = languages;
    document.getElementById('bookingModal').style.display = 'block';
  }

  function closeBookingModal() {
    document.getElementById('bookingModal').style.display = 'none';
  }

  // Close modal when clicking outside
  window.onclick = function(event) {
    const modal = document.getElementById('bookingModal');
    if (event.target == modal) {
      modal.style.display = 'none';
    }
  }
</script>

</body>
</html>
<?php $conn->close(); ?>
