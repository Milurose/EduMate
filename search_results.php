<?php
session_start();
include 'db.php';
include 'layout.php';

$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if (empty($query)) {
  header("Location: index.php");
  exit();
}

renderHeader("Search Results");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  .result-box {
    background: #fff;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 2rem;
  }

  .section-title {
    margin-top: 2rem;
    font-size: 1.5rem;
    font-weight: 600;
    border-bottom: 2px solid #ddd;
    padding-bottom: 0.5rem;
  }

  .profile-link, .post-link {
    text-decoration: none;
    color: #333;
  }

  .profile-link:hover, .post-link:hover {
    text-decoration: underline;
    color: #007bff;
  }
</style>

<div class="container mt-4 mb-5">
  <h2 class="mb-4">🔍 Search Results for: <em><?= htmlspecialchars($query) ?></em></h2>

  <!-- USERS -->
  <div class="result-box">
    <div class="section-title"><i class="fas fa-user"></i> Users</div>
    <?php
    $userStmt = $conn->prepare("SELECT id, name, email, profile_pic FROM users WHERE name LIKE ? OR email LIKE ?");
    $searchTerm = "%$query%";
    $userStmt->bind_param("ss", $searchTerm, $searchTerm);
    $userStmt->execute();
    $users = $userStmt->get_result();

    if ($users->num_rows > 0) {
      echo "<ul class='list-group'>";
      while ($user = $users->fetch_assoc()) {
        $pic = !empty($user['profile_pic']) ? "uploads/" . $user['profile_pic'] : "uploads/default.png";
        echo "
          <li class='list-group-item d-flex align-items-center justify-content-between'>
            <div class='d-flex align-items-center'>
              <img src='$pic' alt='Profile' width='40' height='40' class='rounded-circle me-3'>
              <a class='profile-link' href='public_profile.php?user=" . urlencode($user['name']) . "'>" . htmlspecialchars($user['name']) . "</a>
            </div>
            <small class='text-muted'>" . htmlspecialchars($user['email']) . "</small>
          </li>";
      }
      echo "</ul>";
    } else {
      echo "<p class='text-muted'>No users found.</p>";
    }
    $userStmt->close();
    ?>
  </div>

  <!-- POSTS -->
  <div class="result-box">
    <div class="section-title"><i class="fas fa-file-alt"></i> Posts</div>
    <?php
    $postStmt = $conn->prepare("SELECT p.id, p.content, u.name FROM posts p JOIN users u ON p.user_id = u.id WHERE p.content LIKE ?");
    $postStmt->bind_param("s", $searchTerm);
    $postStmt->execute();
    $posts = $postStmt->get_result();

    if ($posts->num_rows > 0) {
      echo "<ul class='list-group'>";
      while ($post = $posts->fetch_assoc()) {
        $excerpt = htmlspecialchars(substr($post['content'], 0, 100)) . '...';
        echo "
          <li class='list-group-item'>
            <strong>" . htmlspecialchars($post['name']) . "</strong><br>
            <a class='post-link' href='view_post.php?id={$post['id']}'>$excerpt</a>
          </li>";
      }
      echo "</ul>";
    } else {
      echo "<p class='text-muted'>No posts found.</p>";
    }
    $postStmt->close();
    ?>
  </div>

      <!-- CATEGORY MATCH -->
    <div class="result-box">
        <div class="section-title"><i class="fas fa-tags"></i> Category</div>
        <?php
        $catStmt = $conn->prepare("
            SELECT p.id, p.title, p.content, p.category, u.name 
            FROM posts p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.category LIKE ?
        ");
        $catStmt->bind_param("s", $searchTerm);
        $catStmt->execute();
        $categories = $catStmt->get_result();

        if ($categories->num_rows > 0) {
            echo "<ul class='list-group'>";
            while ($catPost = $categories->fetch_assoc()) {
                $excerpt = htmlspecialchars(substr($catPost['content'], 0, 100)) . '...';
                echo "
                  <li class='list-group-item'>
                    <strong>" . htmlspecialchars($catPost['name']) . "</strong>
                    <span class='badge bg-warning ms-2'>" . htmlspecialchars($catPost['category']) . "</span><br>
                    <a class='post-link' href='view_post.php?id={$catPost['id']}'>" . htmlspecialchars($catPost['title']) . " - $excerpt</a>
                  </li>";
            }
            echo "</ul>";
        } else {
            echo "<p class='text-muted'>No posts found in this category.</p>";
        }
        $catStmt->close();
        ?>
    </div>

  </div>

<?php
$conn->close();
renderFooter();
?>

