<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  echo "<script>window.location='login.php';</script>";
  exit;
}

$currentUser = $_SESSION['user_id'];

// Handle friend removal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_friend_id'])) {
  $friendId = intval($_POST['remove_friend_id']);
  $delStmt = $conn->prepare("DELETE FROM friends WHERE 
    (sender_id = ? AND receiver_id = ?) OR 
    (receiver_id = ? AND sender_id = ?)");
  $delStmt->bind_param("iiii", $currentUser, $friendId, $currentUser, $friendId);
  if ($delStmt->execute()) {
    $message = ["type" => "success", "text" => "Friend removed successfully."];
  } else {
    $message = ["type" => "danger", "text" => "Failed to remove friend."];
  }
  $delStmt->close();
}

renderHeader("My Friends");
?>

<!-- Bootstrap + FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="style.css">

<style>
  .friend-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }
  .friend-info {
    display: flex;
    align-items: center;
    gap: 15px;
  }
  .friend-card img {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #ccc;
  }
  .friend-card a {
    font-weight: 600;
    font-size: 1.1rem;
    color: #333;
    text-decoration: none;
  }
  .friend-card a:hover {
    color: #007bff;
  }
  .friends-heading {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 2rem 0 1.5rem;
    text-align: center;
    color: #333;
  }
  body {
    background: #f8f9fa;
    font-family: 'Segoe UI', sans-serif;
  }
  .no-friends {
    text-align: center;
    margin-top: 3rem;
    font-size: 1.2rem;
    color: #777;
  }

  .btn-chat-gradient {
  background: linear-gradient(45deg, #ff7200, #ffb366);
  border: none;
  color: white;
  padding: 6px 14px;
  border-radius: 25px;
  font-weight: 500;
  transition: 0.3s ease;
  box-shadow: 0 4px 10px rgba(255, 114, 0, 0.3);
}

.btn-chat-gradient:hover {
  background: linear-gradient(45deg, #ff8500, #ffc188);
  color: #fff;
  transform: translateY(-1px);
  box-shadow: 0 6px 14px rgba(255, 114, 0, 0.4);
}

</style>

<div class="container mt-4 mb-5">
  <div class="friends-heading"><i class="fas fa-user-friends me-2"></i>My Friends</div>

  <?php if (isset($message)): ?>
    <div class="alert alert-<?= $message['type'] ?> alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($message['text']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <?php
  $stmt = $conn->prepare("
    SELECT u.id, u.name, u.profile_pic 
    FROM users u
    JOIN friends f ON (
      (f.sender_id = ? AND f.receiver_id = u.id) OR 
      (f.receiver_id = ? AND f.sender_id = u.id)
    )
    WHERE f.status = 'accepted'
  ");
  $stmt->bind_param("ii", $currentUser, $currentUser);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    while ($friend = $result->fetch_assoc()) {
      $friendName = htmlspecialchars($friend['name']);
      $friendUser = urlencode($friend['name']);
      $friendId = $friend['id'];
      $friendPic = !empty($friend['profile_pic']) ? $friend['profile_pic'] : 'default.png';
      $picPath = 'uploads/' . htmlspecialchars($friendPic);
  ?>
      <div class="friend-card">
        <div class="friend-info">
          <img src="<?= $picPath ?>" alt="Friend">
          <a href="public_profile.php?user=<?= $friendUser ?>"><?= $friendName ?></a>
        </div>
<div class="d-flex align-items-center gap-2">
  <!-- Chat Button -->
<a href="chat.php?with=<?= $friendId ?>" class="btn btn-sm btn-chat-gradient">
  <i class="fas fa-comments me-1"></i> Chat Now
</a>


  <!-- Remove Friend -->
  <form method="POST" onsubmit="return confirm('Are you sure you want to remove <?= $friendName ?>?')">
    <input type="hidden" name="remove_friend_id" value="<?= $friendId ?>">
    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-user-minus"></i> Remove</button>
  </form>
</div>

      </div>
  <?php
    }
  } else {
    echo "<p class='no-friends'><i class='fas fa-info-circle me-2'></i>You don't have any friends yet. Visit public profiles to send requests.</p>";
  }

  $stmt->close();
  $conn->close();
  ?>
</div>

<?php renderFooter(); ?>
