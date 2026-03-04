<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: dashboard.php");
  exit;
}

$postId = intval($_GET['id']);

// Fetch post details
$stmt = $conn->prepare("
  SELECT p.id, p.content, p.media, p.created_at, u.id AS user_id, u.name, u.profile_pic 
  FROM posts p 
  JOIN users u ON p.user_id = u.id 
  WHERE p.id = ?
");
$stmt->bind_param("i", $postId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<h3 class='text-center mt-5'>Post not found.</h3>";
  exit;
}

$post = $result->fetch_assoc();
$stmt->close();

// Get like count
$likeCount = $conn->query("SELECT COUNT(*) FROM likes WHERE post_id = $postId")->fetch_row()[0];
$hasLiked = false;

if (isset($_SESSION['user_id'])) {
  $userId = $_SESSION['user_id'];
  $checkLike = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
  $checkLike->bind_param("ii", $userId, $postId);
  $checkLike->execute();
  $hasLiked = $checkLike->get_result()->num_rows > 0;
  $checkLike->close();
}

renderHeader("View Post");
?>

<style>
  .post-card {
    max-width: 700px;
    margin: 2rem auto;
    background: #fff;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
  }
  .author-info img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 50%;
  }
  .post-media {
    max-height: 400px;
    margin-top: 1rem;
    border-radius: 10px;
    width: 100%;
    object-fit: contain;
  }
  .like-btn {
    background: none;
    border: none;
    color: <?= $hasLiked ? '#e0245e' : '#888' ?>;
    font-size: 1.5rem;
    cursor: pointer;
  }
</style>

<div class="post-card">
  <div class="d-flex align-items-center author-info mb-3">
    <img src="<?= $post['profile_pic'] ? 'uploads/'.$post['profile_pic'] : 'uploads/default.png' ?>" alt="Profile">
    <div class="ms-3">
      <strong><?= htmlspecialchars($post['name']) ?></strong><br>
      <small class="text-muted"><?= date("F j, Y g:i A", strtotime($post['created_at'])) ?></small>
    </div>
  </div>

  <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

  <?php if (!empty($post['media'])): 
    $ext = pathinfo($post['media'], PATHINFO_EXTENSION);
    $mediaPath = "uploads/" . $post['media'];
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
      echo "<img src='$mediaPath' class='post-media'>";
    } elseif (in_array($ext, ['mp4', 'webm'])) {
      echo "<video controls class='post-media'><source src='$mediaPath' type='video/$ext'></video>";
    }
  endif; ?>

  <div class="mt-3">
    <form action="like.php" method="POST" class="d-inline">
      <input type="hidden" name="post_id" value="<?= $postId ?>">
      <button type="submit" class="like-btn"><i class="fas fa-heart"></i></button>
      <span><?= $likeCount ?> like<?= $likeCount != 1 ? 's' : '' ?></span>
    </form>
  </div>

  <hr>

  <!-- Comments Section -->
  <h5>Comments</h5>

  <?php
  if (isset($_SESSION['user_id'])):
  ?>
    <form method="POST" action="add_comment.php">
      <input type="hidden" name="post_id" value="<?= $postId ?>">
      <textarea name="comment" rows="2" class="form-control mb-2" placeholder="Write a comment..." required></textarea>
      <button class="btn btn-sm btn-primary">Post Comment</button>
    </form>
  <?php else: ?>
    <p><a href="login.php">Login</a> to comment.</p>
  <?php endif; ?>

  <div class="mt-3">
    <?php
    $commentStmt = $conn->prepare("
      SELECT c.comment, c.created_at, u.name 
      FROM comments c 
      JOIN users u ON c.user_id = u.id 
      WHERE c.post_id = ? ORDER BY c.created_at DESC
    ");
    $commentStmt->bind_param("i", $postId);
    $commentStmt->execute();
    $comments = $commentStmt->get_result();

    if ($comments->num_rows > 0) {
      while ($c = $comments->fetch_assoc()) {
        echo "<div class='mb-2'><strong>" . htmlspecialchars($c['name']) . "</strong>: " . htmlspecialchars($c['comment']) . "<br><small class='text-muted'>" . date("d M Y H:i", strtotime($c['created_at'])) . "</small></div>";
      }
    } else {
      echo "<p class='text-muted'>No comments yet.</p>";
    }
    $commentStmt->close();
    ?>
  </div>

  <a href="dashboard.php" class="btn btn-sm btn-secondary mt-4"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

<?php
$conn->close();
renderFooter();
?>
