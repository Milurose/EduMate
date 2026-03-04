<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$userId = (int) $_SESSION['user_id'];

renderHeader("My Workspaces");

// ✅ Prepared statement to get user's workspaces
$stmt = $conn->prepare("
  SELECT 
    w.id AS workspace_id,
    p.title AS project_title,
    p.description
  FROM workspace_members wm
  JOIN workspaces w ON wm.workspace_id = w.id
  JOIN projects p ON w.project_id = p.id
  WHERE wm.user_id = ?
");

if (!$stmt) {
  die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- ✅ Bootstrap UI -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
  <h3>🛠️ My Collaboration Workspaces</h3>

  <?php if ($result->num_rows > 0): ?>
    <div class="list-group mt-3">
      <?php while ($ws = $result->fetch_assoc()): ?>
        <a href="workspace/workspace.php?workspace_id=<?= htmlspecialchars($ws['workspace_id']) ?>" 
           class="list-group-item list-group-item-action">
          <strong><?= htmlspecialchars($ws['project_title']) ?></strong><br>
          <small><?= htmlspecialchars($ws['description']) ?></small>
        </a>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="mt-3 text-muted">No active workspaces yet. Accept a collaboration request to get started.</p>
  <?php endif; ?>
</div>

<?php
$stmt->close();
renderFooter();
?>
