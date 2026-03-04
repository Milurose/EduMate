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

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);

  // Bio update
  if (isset($_POST['bio'])) {
    $bio = trim($_POST['bio']);
    $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
    $stmt->bind_param("si", $bio, $user_id);
    $stmt->execute();
    $stmt->close();
  }

  // Skills update
  if (isset($_POST['skills'])) {
    $skills = trim($_POST['skills']);
    $stmt = $conn->prepare("UPDATE users SET skills = ? WHERE id = ?");
    $stmt->bind_param("si", $skills, $user_id);
    $stmt->execute();
    $stmt->close();
  }

  // Handle profile pic upload
  if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $fileTmp = $_FILES['profile_pic']['tmp_name'];
    $fileName = basename($_FILES['profile_pic']['name']);
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($ext, $allowed)) {
      $newFileName = 'user_' . $user_id . '_' . time() . '.' . $ext;
      $destination = 'uploads/' . $newFileName;
      move_uploaded_file($fileTmp, $destination);

      $stmt = $conn->prepare("UPDATE users SET name = ?, profile_pic = ? WHERE id = ?");
      $stmt->bind_param("ssi", $name, $newFileName, $user_id);
    } else {
      $message = "Invalid image format.";
    }
  } else {
    $stmt = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $user_id);
  }

  if (isset($stmt)) {
    if ($stmt->execute()) {
      $_SESSION['user_name'] = $name;
      $message = "Profile updated successfully.";
    } else {
      $message = "Error updating profile.";
    }
    $stmt->close();
  }
}

// Fetch current user info
$stmt = $conn->prepare("SELECT name, profile_pic, bio, skills FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $profile_pic, $bio, $skills);
$stmt->fetch();
$stmt->close();

$profile_pic = $profile_pic ?: 'default.png';
$bio = $bio ?: '';
$skills = $skills ?: '';

renderHeader('Edit Profile');
?>

<!-- UI -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<div class="container my-4">
  <div class="bg-white p-4 rounded shadow-sm">
    <h3>Edit Profile</h3>
    <?php if ($message): ?>
      <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <!-- Profile Pic -->
      <div class="text-center mb-3">
        <img src="uploads/<?= htmlspecialchars($profile_pic) ?>" alt="Profile Picture"
             style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover;">
      </div>

      <!-- Name -->
      <div class="mb-3">
        <label class="form-label">Full Name:</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
      </div>

      <!-- Profile Pic Upload -->
      <div class="mb-3">
        <label class="form-label">Upload New Profile Picture:</label>
        <input type="file" name="profile_pic" accept="image/*" class="form-control">
      </div>

      <!-- Bio -->
      <div class="mb-3">
        <label class="form-label">Bio:</label>
        <textarea name="bio" rows="4" class="form-control"><?= htmlspecialchars($bio) ?></textarea>
      </div>

      <!-- Skills -->
      <div class="mb-3">
        <label class="form-label">Skills (comma-separated):</label>
        <input type="text" name="skills" value="<?= htmlspecialchars($skills) ?>" class="form-control">
      </div>

      <button class="btn btn-primary">Save Changes</button>
      <a href="reset_password.php" class="btn btn-link">Reset Password</a>
      <a href="profile.php" class="btn btn-outline-secondary float-end">Back to Profile</a>
    </form>
  </div>
</div>

<?php
renderFooter();
$conn->close();
?>
