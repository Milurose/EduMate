<?php 
session_start();
include 'db.php';
include 'layout.php';

// Check if we're getting user by name or email
if (isset($_GET['email'])) {
  $email = trim($_GET['email']);
  $stmt = $conn->prepare("SELECT id, name, email, profile_pic, role, bio, skills, faculty_id_card, created_at FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
} elseif (isset($_GET['user'])) {
  $username = trim($_GET['user']);
  $stmt = $conn->prepare("SELECT id, name, email, profile_pic, role, bio, skills, faculty_id_card, created_at FROM users WHERE name = ?");
  $stmt->bind_param("s", $username);
} else {
  renderHeader('Error');
  echo "<div class='container mt-4'><div class='alert alert-danger'>User not specified.</div></div>";
  echo "<script>setTimeout(() => window.location.href = 'dashboard.php', 2000);</script>";
  renderFooter();
  exit;
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  renderHeader('Error');
  echo "<div class='container mt-4'><div class='alert alert-warning'>User not found.</div></div>";
  echo "<script>setTimeout(() => window.location.href = 'dashboard.php', 2000);</script>";
  renderFooter();
  exit;
}

$user = $result->fetch_assoc();
$user_id    = $user['id'];
$name       = htmlspecialchars($user['name']);
$email      = htmlspecialchars($user['email']);
$profilePic = !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png';
$role       = $user['role'];
$bio        = $user['bio'] ?: '';
$skills     = $user['skills'] ?: '';
$faculty_id = $user['faculty_id_card'];
$joined     = $user['created_at'];

$imagePath = "uploads/" . htmlspecialchars($profilePic);

renderHeader("$name's Profile");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
  .user-link {
    color: #3498db;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }
  .user-link:hover {
    color: #2980b9;
    text-decoration: underline;
  }
  .file-preview {
    max-width: 200px;
    margin-top: 10px;
  }
  .file-preview img {
    max-width: 100%;
    max-height: 150px;
  }
</style>

<?php
// ✅ Success Alert (Friend/Collab Request)
if (isset($_GET['success'])) {
  $msg = '';
  if ($_GET['success'] === 'friend') $msg = '✅ Friend request sent!';
  if ($_GET['success'] === 'collab') $msg = '✅ Collaboration request sent!';
  if ($msg) {
    echo "<div class='container mt-4'>
            <div class='alert alert-success alert-dismissible fade show' role='alert'>
              $msg
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
          </div>";
  }
}
?>

<div class="container text-center mt-5">
  <img src="<?= $imagePath ?>" alt="Profile" class="rounded-circle mb-3" style="width:120px; height:120px; object-fit:cover;">
  <h2><?= $name ?> <?= getRoleBadge($role) ?></h2>
  <p class="text-muted"><?= $email ?></p>
  <p class="text-muted">Joined on <?= date('M d, Y', strtotime($joined)) ?></p>

  <!-- Collaboration Request -->
  <form action="send_collab_request.php" method="POST" class="mb-3" style="max-width:400px; margin:auto;" enctype="multipart/form-data">
    <input type="hidden" name="receiver_id" value="<?= $user_id ?>">
    <input type="text" name="project_title" class="form-control mb-2" placeholder="Project Title" required>
    <textarea name="message" class="form-control mb-2" placeholder="Brief message..." rows="3" required></textarea>
    
    <!-- File Attachment -->
    <div class="mb-2">
      <label for="attachment" class="form-label">📎 Attach Certificate/Resume (Optional)</label>
      <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      <small class="text-muted">Supported formats: PDF, DOC, DOCX, JPG, PNG (Max: 5MB)</small>
    </div>
    
    <!-- File Preview -->
    <div id="filePreview" class="file-preview"></div>
    
    <button type="submit" class="btn btn-primary">Request Collaboration</button>
  </form>

  <!-- Friend Request Section -->
  <?php
  $currentUserId = $_SESSION['user_id'];
  if ($currentUserId != $user_id) {
    $check = $conn->prepare("SELECT status FROM friends WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
    $check->bind_param("iiii", $currentUserId, $user_id, $user_id, $currentUserId);
    $check->execute();
    $result = $check->get_result();

    echo "<div class='text-center'>";
    if ($result->num_rows === 0) {
      echo "<form method='POST' action='send_friend.php'>
              <input type='hidden' name='receiver_id' value='{$user_id}'>
              <button type='submit' class='btn btn-success'>Add Friend</button>
            </form>";
    } else {
      $row = $result->fetch_assoc();
      if ($row['status'] === 'pending') {
        echo "<div class='alert alert-warning mt-2'>Friend request pending.</div>";
      } elseif ($row['status'] === 'accepted') {
        echo "<div class='alert alert-success mt-2'>You are friends ✅</div>";
        echo "<a href='chat.php?with={$user_id}' class='btn btn-outline-primary mt-2'><i class='fas fa-comment'></i> Chat with $name</a>";
      } elseif ($row['status'] === 'rejected') {
        echo "<div class='alert alert-danger mt-2'>Friend request rejected ❌</div>";
      }
    }
    echo "</div>";
    $check->close();
  }
  ?>
</div>

<!-- Bio & Skills -->
<div class="container mt-4">
  <div class="bg-white p-4 rounded shadow-sm">
    <?php if ($bio): ?>
      <h5>📝 Bio</h5>
      <p><?= nl2br(htmlspecialchars($bio)) ?></p>
    <?php endif; ?>

    <?php if ($skills): ?>
      <h5>💡 Skills</h5>
      <p>
        <?php foreach (explode(',', $skills) as $skill): ?>
          <span class="badge bg-secondary me-1"><?= htmlspecialchars(trim($skill)) ?></span>
        <?php endforeach; ?>
      </p>
    <?php endif; ?>

    <?php if (strtolower($role) === 'student' && $faculty_id): ?>
      <h5 class="mt-3">📎 Uploaded ID Card</h5>
      <img src="uploads/<?= htmlspecialchars($faculty_id) ?>" class="img-thumbnail" width="220">
    <?php endif; ?>
  </div>
</div>

<!-- User's Posts -->
<div class="container mt-5">
  <h3>📝 Posts by <?= $name ?></h3>
  <hr>
  <?php
  $stmt = $conn->prepare("SELECT title, content, category, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC");
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $posts = $stmt->get_result();

  if ($posts->num_rows > 0) {
    while ($post = $posts->fetch_assoc()) {
      echo "<div class='mb-4'>";
      echo "<h4>" . htmlspecialchars($post['title']) . "</h4>";
      echo "<p>" . nl2br(htmlspecialchars($post['content'])) . "</p>";
      echo "<p class='text-muted'><em>" . ucfirst($post['category']) . "</em> | Posted on " . date('M d, Y h:i A', strtotime($post['created_at'])) . "</p>";
      echo "</div><hr>";
    }
  } else {
    echo "<p>This user hasn't posted anything yet.</p>";
  }

  $stmt->close();
  $conn->close();
  renderFooter();
  ?>
</div>

<script>
// File preview functionality
document.getElementById('attachment').addEventListener('change', function(e) {
  const file = e.target.files[0];
  const preview = document.getElementById('filePreview');
  preview.innerHTML = '';
  
  if (file) {
    const fileType = file.type;
    const fileName = file.name;
    
    if (fileType.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = function(e) {
        preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="img-thumbnail">`;
      };
      reader.readAsDataURL(file);
    } else {
      preview.innerHTML = `
        <div class="alert alert-info">
          <strong>File:</strong> ${fileName}<br>
          <small>Preview not available for this file type</small>
        </div>
      `;
    }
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
?>