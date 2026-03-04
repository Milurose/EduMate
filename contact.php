<?php
session_start();
include 'db.php';
include 'layout.php';

renderHeader("Contact Us");

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $message = trim($_POST['message']);

  if ($name && $email && $message) {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    if ($stmt->execute()) {
      $success = true;
    } else {
      $error = "❌ Something went wrong. Please try again.";
    }
    $stmt->close();
  } else {
    $error = "⚠️ All fields are required.";
  }
}
?>

<style>
  body {
    background: linear-gradient(to right, #ff7200, #ff9642);
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    margin: 0;
  }

  .contact-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 140px); /* Adjust for header/footer */
    padding: 2rem;
  }

  .contact-box {
    background: #fff;
    padding: 2.5rem 2rem;
    border-radius: 12px;
    width: 100%;
    max-width: 600px;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
  }

  .contact-box h2 {
    color: #ff7200;
    font-weight: 700;
    margin-bottom: 1rem;
  }

  .contact-box p {
    margin-bottom: 1rem;
    color: #444;
  }

  .contact-box label {
    margin-top: 1rem;
    font-weight: 500;
    display: block;
  }

  .contact-box input,
  .contact-box textarea {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    font-family: inherit;
  }

  .contact-box button {
    margin-top: 1.5rem;
    width: 100%;
    background: #ff7200;
    color: white;
    border: none;
    padding: 10px;
    font-weight: bold;
    border-radius: 6px;
    transition: background 0.3s ease;
  }

  .contact-box button:hover {
    background: #e66000;
  }

  .alert {
    padding: 0.9rem 1rem;
    border-radius: 6px;
    margin-top: 1rem;
  }

  .alert-success {
    background-color: #d4edda;
    color: #155724;
  }

  .alert-danger {
    background-color: #f8d7da;
    color: #721c24;
  }
</style>

<div class="contact-wrapper">
  <div class="contact-box">
    <h2><i class="fas fa-envelope-open-text me-1"></i> Contact Us</h2>
    <p>Have questions, feedback, or suggestions? We're happy to hear from you!</p>

    <?php if ($success): ?>
      <div class="alert alert-success">✅ Thank you! Your message has been received.</div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="name">Your Name</label>
      <input type="text" name="name" required>

      <label for="email">Your Email</label>
      <input type="email" name="email" required>

      <label for="message">Your Message</label>
      <textarea name="message" rows="5" required></textarea>

      <button type="submit"><i class="fas fa-paper-plane me-1"></i> Send Message</button>
    </form>
  </div>
</div>

<?php renderFooter(); ?>
