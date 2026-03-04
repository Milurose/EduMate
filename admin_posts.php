<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "<script>alert('Access denied'); window.location='dashboard.php';</script>";
  exit;
}

// Handle post deletion
if (isset($_GET['delete_post'])) {
  $postIdToDelete = intval($_GET['delete_post']);

  $deleteStmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
  $deleteStmt->bind_param("i", $postIdToDelete);
  
  if ($deleteStmt->execute()) {
    echo "<script>alert('Post deleted successfully.'); window.location='admin_posts.php';</script>";
    exit();
  } else {
    echo "<script>alert('Failed to delete post.');</script>";
  }

  $deleteStmt->close();
}


$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS posts.id, title, category, posts.created_at, users.name 
                        FROM posts 
                        JOIN users ON posts.user_id = users.id 
                        WHERE title LIKE ? 
                        ORDER BY posts.created_at DESC 
                        LIMIT ?, ?");
$stmt->bind_param("sii", $search, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();
$total = $conn->query("SELECT FOUND_ROWS()")->fetch_row()[0];
$total_pages = ceil($total / $limit);

renderHeader("Manage Posts");
?>

<!-- Modern Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
  .table th, .table td {
    vertical-align: middle;
  }
  .table tbody tr:hover {
    background-color: #f5f9ff;
  }
  .badge-category {
    font-size: 0.9rem;
    padding: 0.4em 0.7em;
    background-color: #d9f0fc;
    color: #0175b3;
    border-radius: 0.5rem;
  }
  .action-btns .btn {
    margin-right: 5px;
  }
</style>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary"><i class="fas fa-clipboard-list me-2"></i>All Posts</h3>
    <form class="d-flex" method="get">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by title..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button class="btn btn-outline-primary"><i class="fas fa-search"></i></button>
    </form>
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>📌 Title</th>
              <th>👤 Author</th>
              <th>🏷️ Category</th>
              <th>📅 Date</th>
              <th>⚙️ Action</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($post = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($post['title']) ?></td>
                <td><?= htmlspecialchars($post['name']) ?></td>
                <td><span class="badge-category"><?= ucfirst($post['category']) ?></span></td>
                <td><?= date("d M Y", strtotime($post['created_at'])) ?></td>
                <td class="action-btns">
                  <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <a href="admin_posts.php?delete_post=<?= $post['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this post?')">
                    <i class="fas fa-trash-alt"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Pagination -->
  <nav class="mt-4">
    <ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($_GET['search'] ?? '') ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<?php renderFooter(); ?>
