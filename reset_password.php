<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $current = $_POST['current_password'];
  $new = $_POST['new_password'];
  $confirm = $_POST['confirm_password'];

  // Get existing password
  $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $stmt->bind_result($stored_hash);
  $stmt->fetch();
  $stmt->close();

  if (!password_verify($current, $stored_hash)) {
    $message = "❌ Current password is incorrect.";
  } elseif ($new !== $confirm) {
    $message = "❌ New passwords do not match.";
  } elseif (strlen($new) < 6) {
    $message = "❌ Password must be at least 6 characters.";
  } else {
    $new_hashed = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $new_hashed, $user_id);
    $stmt->execute();
    $stmt->close();
    $message = "✅ Password updated successfully.";
  }
}

renderHeader("Reset Password");
?>

<h2>Reset Your Password</h2>
<p style="color:<?php echo strpos($message, '✅') === 0 ? 'green' : 'red'; ?>"><?php echo $message; ?></p>

<form method="POST" style="max-width: 400px;">
  <label>Current Password</label><br>
  <input type="password" name="current_password" required style="width:100%; padding: 8px;"><br><br>

  <label>New Password</label><br>
  <input type="password" name="new_password" required style="width:100%; padding: 8px;"><br><br>

  <label>Confirm New Password</label><br>
  <input type="password" name="confirm_password" required style="width:100%; padding: 8px;"><br><br>

  <button type="submit" style="padding: 10px 20px;">Update Password</button>
</form>

<a href="dashboard.php" style="display:inline-block; margin-top:1rem;">← Back to Dashboard</a>

<?php
renderFooter();
?>
