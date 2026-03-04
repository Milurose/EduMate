<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch profile_pic
$stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($profile_pic);
$stmt->fetch();
$stmt->close();
$profile_pic = $profile_pic ?: 'default.png';

$alert = '';
if (isset($_GET['success'])) {
  $alert = "<div class='alert alert-success text-center'>Post created successfully!</div>";
}
if (isset($_GET['deleted'])) {
  $alert = "<div class='alert alert-danger text-center'>Post deleted!</div>";
}

// Handle new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
  $title = $_POST['title'];
  $content = $_POST['content'];
  $category = $_POST['category'];
  $media = null;

  // Handle file upload based on category
  if (isset($_FILES['media']) && !empty($_FILES['media']['name'])) {
    $fname = uniqid() . "_" . basename($_FILES['media']['name']);
    $target = "uploads/" . $fname;
    
    // Different file validation based on category
    if ($category === 'project submission') {
      // Allow only zip files for project submission
      $allowed_types = ['application/zip', 'application/x-zip-compressed'];
      $file_type = $_FILES['media']['type'];
      $file_extension = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
      
      if (!in_array($file_type, $allowed_types) && $file_extension !== 'zip') {
        $_SESSION['alert'] = "<div class='alert alert-danger text-center'>Only ZIP files are allowed for project submission!</div>";
        header("Location: dashboard.php");
        exit();
      } else if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
        $media = $fname;
      }
    } else {
      // Allow images/videos for other categories
      $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];
      $file_type = $_FILES['media']['type'];
      
      if (!in_array($file_type, $allowed_types)) {
        $_SESSION['alert'] = "<div class='alert alert-danger text-center'>Only images and videos are allowed for this category!</div>";
        header("Location: dashboard.php");
        exit();
      } else if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
        $media = $fname;
      }
    }
  }

  // Check if there's any session alert (error)
  if (!isset($_SESSION['alert'])) {
    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content, category, media) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $title, $content, $category, $media);
    if ($stmt->execute()) {
      $stmt->close();
      header("Location: dashboard.php?success=1");
      exit();
    }
    $stmt->close();
  } else {
    header("Location: dashboard.php");
    exit();
  }
}

// Check for session alert and display it
if (isset($_SESSION['alert'])) {
  $alert = $_SESSION['alert'];
  unset($_SESSION['alert']); // Clear the session alert after displaying
}

// Function to make emails clickable
function makeEmailsClickable($text) {
    // Regular expression to match email addresses
    $pattern = '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/';
    
    // Replace emails with clickable links
    $text = preg_replace_callback($pattern, function($matches) {
        $email = $matches[0];
        return '<a href="public_profile.php?email=' . urlencode($email) . '" class="email-link">' . $email . '</a>';
    }, $text);
    
    return $text;
}

renderHeader("EduMate Feed");
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
  body {
    background: linear-gradient(to right, #ff7200, #ffb366);
    font-family: 'Segoe UI', sans-serif;
  }

  .top-bar {
    background: white;
    padding: 1rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .top-bar img {
    width: 35px; height: 35px;
    border-radius: 50%;
    object-fit: cover;
  }

  .feed-container {
    max-width: 700px;
    margin: 2rem auto;
  }

  .post-card {
    background: white;
    border: 1px solid #dbdbdb;
    border-radius: 8px;
    margin-bottom: 2rem;
    padding: 1rem 1.5rem;
  }

  .post-header {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-bottom: 0.8rem;
  }

  .post-header img {
    width: 32px; height: 32px;
    border-radius: 50%;
    object-fit: cover;
    cursor: pointer;
  }

  .post-header a {
    font-weight: bold;
    text-decoration: none;
    color: #333;
  }

  .post-actions button {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.3rem;
  }

  .post-actions .liked {
    color: red;
  }

  .submit-btn {
    background: #0095f6;
    border: none;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    margin-top: 0.5rem;
  }

  .modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
  }

  .modal-content {
    background: #fff;
    margin: 10% auto;
    padding: 2rem;
    border-radius: 8px;
    max-width: 500px;
  }

  .file-info {
    font-size: 0.9rem;
    color: #666;
    margin-top: 0.25rem;
  }

  .email-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 500;
    border-bottom: 1px dotted #007bff;
    transition: all 0.2s ease;
  }

  .email-link:hover {
    color: #0056b3;
    text-decoration: underline;
    border-bottom: 1px solid #0056b3;
  }
</style>

<div class="top-bar">
  <h2>EduMate</h2>
  <div onclick="location.href='profile.php'" style="cursor:pointer;">
    <img src="uploads/<?= htmlspecialchars($profile_pic) ?>" alt="Profile">
    <span style="margin-left:0.5rem;"><?= htmlspecialchars($user_name) ?></span>
  </div>
</div>

<div class="feed-container">
  <?= $alert ?>
  <button class="submit-btn mb-4" onclick="openModal()">+ New Post</button>

  <div id="postModal" class="modal">
    <div class="modal-content">
      <h4>New Post</h4>
      <form method="POST" enctype="multipart/form-data" id="postForm">
        <input type="text" name="title" placeholder="Title" required class="form-control mb-2">
        <textarea name="content" placeholder="What's on your mind?" rows="2" class="form-control mb-2" required></textarea>
        
        <select name="category" class="form-select mb-2" id="categorySelect" onchange="updateFileInput()">
          <option value="project idea">Project Idea</option>
          <option value="academic doubt">Academic Doubt</option>
          <option value="team request">Team Request</option>
          <option value="project submission">Project Submission</option>
        </select>
        
        <input type="file" name="media" class="form-control mb-2" id="mediaInput" accept="image/*,video/*">
        <div class="file-info" id="fileInfo">Allowed: Images and Videos</div>
        
        <button class="submit-btn" type="submit">Post</button>
        <button type="button" onclick="closeModal()" class="submit-btn" style="background:#ccc;">Cancel</button>
      </form>
    </div>
  </div>

  <?php
  $res = $conn->query("SELECT p.*, u.name, u.profile_pic,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS like_count,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = $user_id) AS liked_by_user
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.updated_at DESC, p.created_at DESC");

  while ($row = $res->fetch_assoc()):
    $profileLink = ($row['user_id'] == $user_id) ? 'profile.php' : 'public_profile.php?user=' . urlencode($row['name']);
  ?>
  <div class="post-card">
    <div class="post-header">
      <img src="uploads/<?= htmlspecialchars($row['profile_pic'] ?: 'default.png') ?>" onclick="location.href='<?= $profileLink ?>'">
      <a href="<?= $profileLink ?>"><?= htmlspecialchars($row['name']) ?></a>
      <?php if ($row['user_id'] == $user_id): ?>
        <div style="margin-left:auto;">
          <button onclick="deletePost(<?= $row['id'] ?>)">🗑️</button>
        </div>
      <?php endif; ?>
    </div>
    <h5><?= htmlspecialchars($row['title']) ?></h5>
    <p><?= makeEmailsClickable(nl2br(htmlspecialchars($row['content']))) ?></p>
    
    <?php if (!empty($row['media'])): ?>
      <?php if ($row['category'] === 'project submission'): ?>
        <!-- Project Submission - Show download link for ZIP files -->
        <div class="mt-3">
          <i class="fas fa-file-archive"></i> 
          <a href="uploads/<?= htmlspecialchars($row['media']) ?>" download class="btn btn-sm btn-outline-primary">
            Download Project Files
          </a>
          <small class="text-muted">ZIP Archive</small>
        </div>
      <?php elseif (preg_match('/\.(jpg|jpeg|png|gif)$/i', $row['media'])): ?>
        <img src="uploads/<?= htmlspecialchars($row['media']) ?>" style="max-width:100%; border-radius:5px; margin-top:10px;">
      <?php elseif (preg_match('/\.(mp4|webm|ogg)$/i', $row['media'])): ?>
        <video src="uploads/<?= htmlspecialchars($row['media']) ?>" controls style="max-width:100%; border-radius:5px; margin-top:10px;"></video>
      <?php endif; ?>
    <?php endif; ?>
    
    <div class="post-actions mt-2">
      <button class="like-btn <?= $row['liked_by_user'] ? 'liked' : '' ?>" data-post="<?= $row['id'] ?>">
        <i class="fa fa-heart"></i> <span class="like-count"><?= $row['like_count'] ?></span>
      </button>
    </div>
    
    <!-- Comment Input -->
    <div class="mt-3">
      <textarea class="form-control comment-text" placeholder="Write a comment..." rows="2" data-post-id="<?= $row['id'] ?>"></textarea>
      <button class="submit-btn mt-2 post-comment-btn" data-post-id="<?= $row['id'] ?>">Comment</button>
    </div>

    <!-- Comments Display -->
    <div class="comments mt-3" id="comments-<?= $row['id'] ?>"></div>
  </div>
  <?php endwhile; ?>
</div>

<script>
function openModal() {
  document.getElementById('postModal').style.display = 'block';
}

function closeModal() {
  document.getElementById('postModal').style.display = 'none';
}

function updateFileInput() {
  const category = document.getElementById('categorySelect').value;
  const fileInput = document.getElementById('mediaInput');
  const fileInfo = document.getElementById('fileInfo');
  
  if (category === 'project submission') {
    fileInput.accept = '.zip,application/zip';
    fileInfo.textContent = 'Allowed: ZIP files only (Max 50MB)';
  } else {
    fileInput.accept = 'image/*,video/*';
    fileInfo.textContent = 'Allowed: Images and Videos';
  }
}

function deletePost(id) {
  if (confirm("Delete this post?")) {
    window.location.href = "post_action.php?action=delete&id=" + id;
  }
}

// AJAX like
document.querySelectorAll('.like-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const postId = this.dataset.post;
    fetch('like.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        this.classList.toggle('liked');
        this.querySelector('.like-count').textContent = data.like_count;
      }
    });
  });
});

// Submit comment
document.querySelectorAll('.post-comment-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const postId = this.dataset.postId;
    const textarea = document.querySelector(`.comment-text[data-post-id='${postId}']`);
    const comment = textarea.value.trim();
    if (!comment) return;

    fetch('comment.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `post_id=${postId}&comment=${encodeURIComponent(comment)}`
    })
    .then(res => res.text())
    .then(html => {
      document.querySelector(`#comments-${postId}`).innerHTML = html;
      textarea.value = ''; // clear after submit
    });
  });
});

// Load comments initially
document.querySelectorAll('.comments').forEach(container => {
  const postId = container.id.split('-')[1];
  fetch(`comment.php?post_id=${postId}`)
    .then(res => res.text())
    .then(html => {
      container.innerHTML = html;
    });
});
</script>

<?php renderFooter(); ?>