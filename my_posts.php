<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$userId = $_SESSION['user_id'];

// ✅ Handle Edit BEFORE any HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_post_id'])) {
    $postId = intval($_POST['edit_post_id']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = $_POST['category'];
    $media = null;

    // If new media uploaded
    if (!empty($_FILES['media']['name'])) {
        $fname = uniqid() . "_" . basename($_FILES['media']['name']);
        $target = "uploads/" . $fname;
        
        // File validation based on category
        if ($category === 'project submission') {
            // Allow only zip files for project submission
            $allowed_types = ['application/zip', 'application/x-zip-compressed'];
            $file_type = $_FILES['media']['type'];
            $file_extension = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($file_type, $allowed_types) && $file_extension !== 'zip') {
                $_SESSION['error'] = "Only ZIP files are allowed for project submission!";
                header("Location: my_posts.php?error=1");
                exit;
            } else if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
                $media = $fname;
            }
        } else {
            // Allow images/videos for other categories
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];
            $file_type = $_FILES['media']['type'];
            
            if (!in_array($file_type, $allowed_types)) {
                $_SESSION['error'] = "Only images and videos are allowed for this category!";
                header("Location: my_posts.php?error=1");
                exit;
            } else if (move_uploaded_file($_FILES['media']['tmp_name'], $target)) {
                $media = $fname;
            }
        }
    }

    if ($media) {
        $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, category=?, media=?, updated_at=NOW() WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssii", $title, $content, $category, $media, $postId, $userId);
    } else {
        $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, category=?, updated_at=NOW() WHERE id=? AND user_id=?");
        $stmt->bind_param("sssii", $title, $content, $category, $postId, $userId);
    }
    $stmt->execute();
    $stmt->close();

    header("Location: my_posts.php?updated=1");
    exit;
}

// ✅ Handle Delete BEFORE any HTML
if (isset($_GET['delete'])) {
    $postId = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM posts WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $postId, $userId);
    $stmt->execute();
    $stmt->close();

    header("Location: my_posts.php?deleted=1");
    exit;
}

// Fetch My Posts
$res = $conn->prepare("SELECT id, title, content, category, media, created_at, updated_at 
                       FROM posts WHERE user_id=? ORDER BY updated_at DESC, created_at DESC");
$res->bind_param("i", $userId);
$res->execute();
$posts = $res->get_result();

renderHeader("My Posts"); // ✅ Now safe, comes after all header() calls
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.post-card {
    background: #fff;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    transition: transform 0.2s ease;
}
.post-card:hover { transform: translateY(-3px); }
.post-title { font-weight: bold; font-size: 1.2rem; }
.post-img { max-height: 250px; border-radius: 8px; margin-top: 10px; }
.action-links a { margin-right: 15px; font-weight: bold; text-decoration: none; }
.action-links a.edit { color: #007bff; }
.action-links a.delete { color: #dc3545; }
.edit-heading { padding: 8px 0; border-top: 2px solid #f1f1f1; margin-top: 10px; }
.edit-heading h5 { font-weight: bold; color: #007bff; display: flex; align-items: center; gap: 5px; }
.file-info { font-size: 0.8rem; color: #666; margin-top: 0.25rem; }
.project-file { background: #f8f9fa; padding: 10px; border-radius: 5px; margin-top: 10px; }
</style>

<div class="container mt-4">
  <h3>📌 My Posts</h3>

  <?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">✅ Post updated successfully!</div>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-danger">🗑️ Post deleted.</div>
  <?php endif; ?>
  <?php if (isset($_GET['error']) && isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">❌ <?= htmlspecialchars($_SESSION['error']) ?></div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <?php while ($row = $posts->fetch_assoc()): ?>
    <div class="card mb-3">
      <div class="card-body">
        <h5><?= htmlspecialchars($row['title']) ?></h5>
        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        <small class="text-muted">Category: <?= htmlspecialchars($row['category']) ?> | 
          Updated: <?= date("M d, Y h:i A", strtotime($row['updated_at'])) ?></small>
        
        <?php if ($row['media']): ?>
          <?php if ($row['category'] === 'project submission'): ?>
            <!-- Project Submission - Show download link for ZIP files -->
            <div class="project-file">
              <i class="fas fa-file-archive"></i> 
              <strong>Project Files:</strong>
              <a href="uploads/<?= htmlspecialchars($row['media']) ?>" download class="btn btn-sm btn-outline-primary ms-2">
                <i class="fas fa-download"></i> Download ZIP
              </a>
              <small class="text-muted ms-2">ZIP Archive</small>
            </div>
          <?php elseif (preg_match('/\.(jpg|jpeg|png|gif)$/i', $row['media'])): ?>
            <div><img src="uploads/<?= $row['media'] ?>" class="img-fluid mt-2 rounded"></div>
          <?php elseif (preg_match('/\.(mp4|webm|ogg)$/i', $row['media'])): ?>
            <div><video src="uploads/<?= $row['media'] ?>" controls class="w-100 mt-2 rounded"></video></div>
          <?php endif; ?>
        <?php endif; ?>

        <!-- ✏ Edit Heading -->
        <div class="edit-heading mt-3">
          <h5 class="text-primary"><i class="fas fa-edit"></i> Edit</h5>
        </div>

        <!-- Edit Form -->
        <form method="POST" enctype="multipart/form-data" class="mt-3">
          <input type="hidden" name="edit_post_id" value="<?= $row['id'] ?>">
          
          <div class="mb-2">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
          </div>
          
          <div class="mb-2">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="3" required><?= htmlspecialchars($row['content']) ?></textarea>
          </div>
          
          <div class="mb-2">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" id="category_<?= $row['id'] ?>" onchange="updateFileInput(<?= $row['id'] ?>)">
              <option value="project idea" <?= $row['category']=='project idea'?'selected':'' ?>>Project Idea</option>
              <option value="academic doubt" <?= $row['category']=='academic doubt'?'selected':'' ?>>Academic Doubt</option>
              <option value="team request" <?= $row['category']=='team request'?'selected':'' ?>>Team Request</option>
              <option value="project submission" <?= $row['category']=='project submission'?'selected':'' ?>>Project Submission</option>
            </select>
          </div>
          
          <div class="mb-2">
            <label class="form-label">Media/File</label>
            <input type="file" name="media" class="form-control" id="media_<?= $row['id'] ?>" accept="image/*,video/*">
            <div class="file-info" id="fileInfo_<?= $row['id'] ?>">
              <?php if ($row['category'] === 'project submission'): ?>
                Allowed: ZIP files only (Max 50MB)
              <?php else: ?>
                Allowed: Images and Videos
              <?php endif; ?>
            </div>
            
            <?php if ($row['media']): ?>
              <div class="mt-1">
                <small class="text-muted">
                  Current file: <?= htmlspecialchars($row['media']) ?>
                  <?php if ($row['category'] === 'project submission'): ?>
                    (ZIP Archive)
                  <?php else: ?>
                    (<?= preg_match('/\.(jpg|jpeg|png|gif)$/i', $row['media']) ? 'Image' : 'Video' ?>)
                  <?php endif; ?>
                </small>
              </div>
            <?php endif; ?>
          </div>
          
          <div class="d-flex gap-2">
            <button class="btn btn-primary btn-sm">
              <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="my_posts.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">
              <i class="fas fa-trash"></i> Delete
            </a>
          </div>
        </form>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<script>
function updateFileInput(postId) {
  const category = document.getElementById('category_' + postId).value;
  const fileInput = document.getElementById('media_' + postId);
  const fileInfo = document.getElementById('fileInfo_' + postId);
  
  if (category === 'project submission') {
    fileInput.accept = '.zip,application/zip';
    fileInfo.textContent = 'Allowed: ZIP files only (Max 50MB)';
    fileInfo.className = 'file-info text-success';
  } else {
    fileInput.accept = 'image/*,video/*';
    fileInfo.textContent = 'Allowed: Images and Videos';
    fileInfo.className = 'file-info';
  }
}

// Initialize file input for each post on page load
document.addEventListener('DOMContentLoaded', function() {
  <?php 
  // Reset pointer to beginning of result set
  $posts->data_seek(0);
  while ($row = $posts->fetch_assoc()): ?>
    updateFileInput(<?= $row['id'] ?>);
  <?php endwhile; ?>
});
</script>

<?php renderFooter(); ?>





