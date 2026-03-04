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

// Handle bio/skills update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['update_bio'])) {
    $bio = trim($_POST['bio']);
    $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
    $stmt->bind_param("si", $bio, $user_id);
    if ($stmt->execute()) {
      $_SESSION['success_message'] = "Bio updated successfully.";
    }
    $stmt->close();
  }

  if (isset($_POST['update_skills'])) {
    $skills = trim($_POST['skills']);
    $stmt = $conn->prepare("UPDATE users SET skills = ? WHERE id = ?");
    $stmt->bind_param("si", $skills, $user_id);
    if ($stmt->execute()) {
      $_SESSION['success_message'] = "Skills updated successfully.";
    }
    $stmt->close();
  }
  
  // Redirect to prevent form resubmission
  header("Location: " . $_SERVER['PHP_SELF']);
  exit();
}

// Check for success message from session
if (isset($_SESSION['success_message'])) {
  $message = $_SESSION['success_message'];
  unset($_SESSION['success_message']); // Clear the message after displaying
}

// Fetch user details
$sql = "SELECT name, email, created_at, profile_pic, role, faculty_id_card, bio, skills FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $joined, $profile_pic, $role, $faculty_id_card, $bio, $skills);
$stmt->fetch();
$stmt->close();

$profile_pic = $profile_pic ?: 'default.png';
$faculty_id_card = $faculty_id_card ?: null;
$bio = $bio ?: '';
$skills = $skills ?: '';

// Profile completion calculation
$fields = [
  'Name' => $name,
  'Email' => $email,
  'Profile Picture' => $profile_pic !== 'default.png',
  'Bio' => $bio,
  'Skills' => $skills,
];
$filled = 0;
foreach ($fields as $value) {
  if (!empty($value)) $filled++;
}
$total_fields = count($fields);
$completion = round(($filled / $total_fields) * 100);

renderHeader('My Profile');
?>

<!-- Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="style.css">
<style>
  .profile-pic {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 50%;
    border: 1px solid #ccc;
  }
  .sidebar-dark {
    background: #1e293b;
    color: white;
  }
  .sidebar-dark a {
    color: white;
    text-decoration: none;
    display: block;
    margin-bottom: 0.5rem;
    padding: 0.5rem 0.75rem;
    border-radius: 5px;
  }
  .sidebar-dark a:hover {
    color: #ffc107;
    background: #334155;
  }
  .alert-auto-hide {
    animation: fadeOut 5s forwards;
  }
  @keyframes fadeOut {
    0% { opacity: 1; }
    80% { opacity: 1; }
    100% { opacity: 0; display: none; }
  }
</style>

<div class="container my-4">
  <div class="row g-4">
    <!-- Sidebar -->
    <div class="col-md-4">
      <div class="sidebar-dark p-3 rounded shadow-sm">
        <a href="edit_profile.php"><i class="fas fa-user-edit me-2"></i>Edit Profile</a>
        <a href="my_posts.php"><i class="fas fa-thumbtack"></i> My Posts</a>
        <a href="dashboard.php"><i class="fas fa-th-large me-2"></i>Dashboard</a>
        <a href="friend_requests.php"><i class="fas fa-user-friends me-2"></i>Friend Requests</a>
        <a href="friends_list.php"><i class="fas fa-users me-2"></i>Friends</a>
        <a href="friends_list.php"><i class="fas fa-comments me-2"></i>Chats</a>
        <a href="collab_requests.php"><i class="fas fa-handshake me-2"></i>Collab Requests</a>
        <a href="my_workspaces.php"><i class="fas fa-people-arrows me-2"></i>Workspaces</a>
        <?php if (strtolower($role) === 'admin'): ?>
          <a href="admin_panel.php"><i class="fas fa-tools me-2"></i>Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
      </div>
    </div>

    <!-- Profile Content -->
    <div class="col-md-8">
      <div class="bg-white p-4 rounded shadow-sm">
        <div class="text-center mb-3">
          <img src="uploads/<?= htmlspecialchars($profile_pic) ?>" class="profile-pic mb-2">
          <h3><?= htmlspecialchars($name) ?> <?= getRoleBadge($role) ?></h3>
          <p><strong>Email:</strong> <?= htmlspecialchars($email) ?><br>
             <strong>Joined:</strong> <?= htmlspecialchars($joined) ?></p>
        </div>

        <?php if ($message): ?>
          <div class="alert alert-success alert-auto-hide" id="successAlert">
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>

        <!-- Completion Meter -->
        <?php if ($completion < 100): ?>
          <h6>Profile Completion: <?= $completion ?>%</h6>
          <div class="progress mb-3" style="height: 20px;">
            <div class="progress-bar <?= $completion >= 80 ? 'bg-success' : ($completion >= 50 ? 'bg-warning' : 'bg-danger') ?>"
                 style="width: <?= $completion ?>%;">
              <?= $completion ?>%
            </div>
          </div>

          <!-- Incomplete Fields List (excluding Faculty ID) -->
          <ul class="text-muted">
            <?php foreach ($fields as $label => $value): ?>
              <?php 
                // Skip Faculty ID in incomplete list
                if ($label === 'Faculty ID') continue;
                if (empty($value) || $value === 'default.png'): 
              ?>
                <li><i class="fas fa-circle-exclamation text-warning me-1"></i> <?= $label ?> is incomplete</li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <!-- Bio -->
        <hr>
        <h5>📝 Bio</h5>
        <form method="POST">
          <textarea name="bio" rows="4" class="form-control mb-2" placeholder="Write a short bio..."><?= htmlspecialchars($bio) ?></textarea>
          <button class="btn btn-sm btn-primary" name="update_bio" type="submit">Update Bio</button>
        </form>

        <!-- Skills -->
        <hr>
        <h5>💡 Skills</h5>
        <form method="POST">
          <input type="text" name="skills" class="form-control mb-2" value="<?= htmlspecialchars($skills) ?>" placeholder="e.g. Python, UI/UX, SQL">
          <button class="btn btn-sm btn-primary" name="update_skills" type="submit">Update Skills</button>
        </form>
      </div>

      <!-- Faculty Upload -->
      <?php if ($role === 'student'): ?>
        <div class="bg-white p-3 mt-4 rounded shadow-sm">
          <h5>Want to become a Faculty?</h5>
          <?php if ($faculty_id_card): ?>
            <p><strong>Status:</strong> ID uploaded ✅ (Pending admin approval)</p>
            <img src="uploads/<?= htmlspecialchars($faculty_id_card) ?>" class="img-fluid rounded" width="200">
          <?php else: ?>
            <form action="upload_faculty_id.php" method="POST" enctype="multipart/form-data">
              <input type="file" name="faculty_id" accept="image/*" class="form-control mb-2" required>
              <button class="btn btn-primary" type="submit">Upload ID Card</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
// Auto-hide success message after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
  const alert = document.getElementById('successAlert');
  if (alert) {
    setTimeout(() => {
      alert.style.display = 'none';
    }, 5000);
  }
});
</script>

<?php
function getRoleBadge($role) {
  $role = strtolower(trim($role));
  return match ($role) {
    'admin'   => "<span class='badge bg-danger'><i class='fas fa-crown'></i> Admin</span>",
    'faculty' => "<span class='badge bg-primary'><i class='fas fa-chalkboard-teacher'></i> Faculty</span>",
    'student' => "<span class='badge bg-success'><i class='fas fa-user-graduate'></i> Student</span>",
    default   => "<span class='badge bg-secondary'><i class='fas fa-user'></i> User</span>"
  };
}

renderFooter();
?>
