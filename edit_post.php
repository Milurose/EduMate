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

$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = "";

// Update post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $content = $_POST['content'];
  $category = $_POST['category'];

  $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ?, category = ? WHERE id = ?");
  $stmt->bind_param("sssi", $title, $content, $category, $post_id);
  if ($stmt->execute()) {
    $message = "Post updated successfully.";
  } else {
    $message = "Update failed.";
  }
  $stmt->close();
}

// Get post data
$stmt = $conn->prepare("SELECT title, content, category FROM posts WHERE id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$stmt->bind_result($title, $content, $category);
$stmt->fetch();
$stmt->close();

renderHeader("Edit Post");
?>

<h2>Edit Post</h2>
<p style="color: green;"><?php echo $message; ?></p>

<form method="POST">
  <label>Title</label><br>
  <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required style="width: 100%; padding: 8px;"><br><br>

  <label>Content</label><br>
  <textarea name="content" rows="6" required style="width: 100%; padding: 8px;"><?php echo htmlspecialchars($content); ?></textarea><br><br>

  <label>Category</label><br>
  <select name="category" required style="width: 100%; padding: 8px;">
    <option value="idea" <?php if ($category === 'idea') echo 'selected'; ?>>Project Idea</option>
    <option value="doubt" <?php if ($category === 'doubt') echo 'selected'; ?>>Academic Doubt</option>
    <option value="team" <?php if ($category === 'team') echo 'selected'; ?>>Team Request</option>
  </select><br><br>

  <button type="submit" style="padding: 10px 20px;">Update Post</button>
</form>

<a href="admin_panel.php" style="display:inline-block; margin-top:1rem;">← Back to Admin Panel</a>

<?php
renderFooter();
?>
