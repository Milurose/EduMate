<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Admin check
$user_id = $_SESSION['user_id'];
$is_admin = false;
$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "<script>alert('Admins only'); window.location='dashboard.php';</script>";
  exit();
}

$edit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Update user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $admin_flag = isset($_POST['is_admin']) ? 1 : 0;

  $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, is_admin = ? WHERE id = ?");
  $stmt->bind_param("ssii", $name, $email, $admin_flag, $edit_id);
  if ($stmt->execute()) {
    $message = "User updated successfully.";
  } else {
    $message = "Update failed.";
  }
  $stmt->close();
}

// Get user data
$stmt = $conn->prepare("SELECT name, email, is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $edit_id);
$stmt->execute();
$stmt->bind_result($name, $email, $is_admin_user);
$stmt->fetch();
$stmt->close();

renderHeader("Edit User");
?>

<h2>Edit User</h2>
<p style="color: green;"><?php echo $message; ?></p>

<form method="POST">
  <label>Name</label><br>
  <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required style="width: 100%; padding: 8px;"><br><br>

  <label>Email</label><br>
  <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required style="width: 100%; padding: 8px;"><br><br>

  <label><input type="checkbox" name="is_admin" <?php if ($is_admin_user) echo 'checked'; ?>> Is Admin</label><br><br>

  <button type="submit" style="padding: 10px 20px;">Update User</button>
</form>

<a href="admin_panel.php" style="display:inline-block; margin-top:1rem;">← Back to Admin Panel</a>

<?php
renderFooter();
?>
