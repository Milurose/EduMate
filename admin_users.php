<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Check if admin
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

// Handle Role Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['user_id'], $_POST['action'])) {
    $uid = intval($_POST['user_id']);
    if ($_POST['action'] === 'promote') {
      $conn->query("UPDATE users SET role = 'faculty' WHERE id = $uid");
    } elseif ($_POST['action'] === 'demote') {
      $conn->query("UPDATE users SET role = 'student' WHERE id = $uid");
    }
  }
}

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
  $delId = intval($_GET['delete']);
  $conn->query("DELETE FROM users WHERE id = $delId");
  echo "<script>alert('User deleted.'); window.location='admin_users.php';</script>";
  exit;
}

// Search filter
$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS id, name, email, role, created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC LIMIT ?, ?");
$stmt->bind_param("ssii", $search, $search, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();
$total = $conn->query("SELECT FOUND_ROWS()")->fetch_row()[0];
$total_pages = ceil($total / $limit);

renderHeader("Manage Users");
?>

<!-- Bootstrap + Style -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  body { background-color: #f4f6f9; }
  .card { border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
  .badge { font-size: 0.9rem; }
  .table td, .table th { vertical-align: middle; }
  .delete-btn { color: red; text-decoration: none; }
  .delete-btn:hover { text-decoration: underline; }
</style>

<div class="container mt-4">
  <div class="card p-4">
    <h3 class="mb-4"><i class="fas fa-users"></i> Manage Users</h3>

    <form class="d-flex mb-3" method="get">
      <input type="text" name="search" class="form-control me-2" placeholder="Search by name or email..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-hover table-striped align-middle">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($user = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
              <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'faculty' ? 'primary' : 'success') ?>">
                <?= ucfirst($user['role']) ?>
              </span>
            </td>
            <td><?= date("d M Y", strtotime($user['created_at'])) ?></td>
            <td>
              <div class="d-flex gap-2 flex-wrap">
                <!-- Promote/Demote -->
                <?php if ($user['role'] === 'student'): ?>
                  <form method="POST">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <input type="hidden" name="action" value="promote">
                    <button class="btn btn-sm btn-outline-primary" onclick="return confirm('Promote to Faculty?')">
                      <i class="fas fa-arrow-up"></i> Promote
                    </button>
                  </form>
                <?php elseif ($user['role'] === 'faculty'): ?>
                  <form method="POST">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <input type="hidden" name="action" value="demote">
                    <button class="btn btn-sm btn-outline-warning" onclick="return confirm('Demote to Student?')">
                      <i class="fas fa-arrow-down"></i> Demote
                    </button>
                  </form>
                <?php endif; ?>

                <!-- Delete -->
                <a href="?delete=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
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
</div>

<?php
$conn->close();
renderFooter();
?>
