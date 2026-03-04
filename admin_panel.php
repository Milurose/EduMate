<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Check if current user is admin
$is_admin = false;
$admin_stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$admin_stmt->bind_param("i", $user_id);
$admin_stmt->execute();
$admin_stmt->bind_result($is_admin);
$admin_stmt->fetch();
$admin_stmt->close();

if (!$is_admin) {
  echo "<script>alert('Access denied. Admins only.'); window.location='dashboard.php';</script>";
  exit();
}

renderHeader("Admin Panel");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style.css">

<style>
  body {
    background: #f1f4f9;
    font-family: 'Segoe UI', sans-serif;
  }
  .sidebar {
    background: #1e293b;
    min-height: 100vh;
    padding: 2rem 1rem;
    color: white;
  }
  .sidebar a {
    display: block;
    padding: 0.6rem 1rem;
    color: #ccc;
    text-decoration: none;
    margin-bottom: 10px;
    border-radius: 5px;
  }
  .sidebar a:hover, .sidebar a.active {
    background: #334155;
    color: white;
  }
  .stat-card {
    border-radius: 10px;
    padding: 2rem;
    color: white;
    text-align: center;
    height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-decoration: none;
  }
  .stat-card:hover {
    transform: translateY(-5px);
    opacity: 0.95;
  }
  .stat-card h3 {
    font-size: 2.5rem;
    margin: 0.5rem 0 0;
  }
</style>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h4><i class="fas fa-crown"></i> Admin Panel</h4>
      <a href="dashboard.php"><i class="fas fa-th"></i> Dashboard</a>
      <a href="admin_panel.php" class="active"><i class="fas fa-tools"></i> Admin Controls</a>
      <a href="admin_posts.php"><i class="fas fa-file-alt"></i> All Posts</a>
      <a href="admin_users.php"><i class="fas fa-users"></i> All Users</a>
      <a href="admin_comments.php"><i class="fas fa-comments"></i> Manage Comments</a>
      <a href="admin_analytics.php"><i class="fas fa-chart-line"></i> Analytics</a>
      <a href="admin_enquiries.php"><i class="fas fa-envelope-open-text"></i> Contact Enquiries</a> 
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main -->
    <div class="col-md-9 p-4">
      <h3 class="mb-4">👨‍💼 Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h3>

      <!-- Stats -->
      <div class="row g-4 mb-5">
        <?php
        $stats = [
          ['Total Users', 'users', '#007acc', 'admin_users.php', 'fa-users', 'id="totalUserCount"'],
          ['Total Posts', 'posts', '#28a745', 'admin_posts.php', 'fa-file-alt', 'id="totalPostsCount"'],
          ['Total Likes', 'likes', '#ff6f00', 'admin_analytics.php', 'fa-heart', ''],
          ['Total Comments', 'comments', '#6f42c1', 'admin_comments.php', 'fa-comment', 'id="totalCommentsCount"']
        ];

        foreach ($stats as [$label, $table, $color, $link, $icon, $extraId]) {
          $count = $conn->query("SELECT COUNT(*) FROM $table")->fetch_row()[0];
          echo "
            <div class='col-md-6'>
              <a href='$link' class='stat-card' style='background:$color;'>
                <i class='fas $icon fa-2x'></i>
                <h5 class='mt-2'>$label</h5>
                <h3 $extraId>$count</h3>
              </a>
            </div>
          ";
        }
        ?>
      </div>
   
<!-- Faculty ID Approval -->
<hr class='my-4'>
<h4>🎓 Faculty Verification Requests</h4>

<?php
$pendingFaculty = $conn->query("SELECT id, name, email, faculty_id_card FROM users WHERE role = 'student' AND faculty_id_card IS NOT NULL");

if ($pendingFaculty && $pendingFaculty->num_rows > 0) {
  echo "<div class='table-responsive'><table class='table table-bordered align-middle'>
          <thead class='table-light'>
            <tr><th>Name</th><th>Email</th><th>ID Card</th><th>Action</th></tr>
          </thead><tbody>";

  while ($user = $pendingFaculty->fetch_assoc()) {
    $userId = (int) $user['id']; // sanitize output
    $userName = htmlspecialchars($user['name']);
    $userEmail = htmlspecialchars($user['email']);
    $idCard = htmlspecialchars($user['faculty_id_card']);

    echo "<tr>
            <td>$userName</td>
            <td>$userEmail</td>
            <td>
              <a href='uploads/$idCard' target='_blank'>
                <img src='uploads/$idCard' alt='ID Card' width='70' style='border:2px solid #ccc; border-radius:6px;'>
              </a>
            </td>
            <td>
              <form action='approve_faculty.php' method='POST' class='d-inline'>
                <input type='hidden' name='user_id' value='$userId'>
                <button type='submit' class='btn btn-sm btn-success' onclick=\"return confirm('Approve as faculty?');\">
                  <i class='fas fa-check'></i> Approve
                </button>
              </form>
              <form action='decline_faculty.php' method='POST' class='d-inline ms-2'>
                <input type='hidden' name='user_id' value='$userId'>
                <button type='submit' class='btn btn-sm btn-danger' onclick=\"return confirm('Decline request?');\">
                  <i class='fas fa-times'></i> Decline
                </button>
              </form>
            </td>
          </tr>";
  }

  echo "</tbody></table></div>";
} else {
  echo "<p class='text-muted'>No faculty approval requests found.</p>";
}
?>

<?php if (isset($_GET['declined'])): ?>
  <div class="alert alert-danger">❌ Faculty request declined.</div>
<?php endif; ?>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  function refreshUserCount() {

    $.get('get_user_count.php', function(count) {
      $('#totalUserCount').text(count);
    });

     $.get('get_post_count.php', function(count) {
      $('#totalPostsCount').text(count);
    });

  
    $.get('get_comment_count.php', function(count) {
      $('#totalCommentsCount').text(count);
    });
  }
  setInterval(refreshUserCount, 3000);
</script>


<?php
$conn->close();
renderFooter();
?>
