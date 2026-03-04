<?php
session_start();
include '../db.php';

if (!isset($_GET['workspace_id'])) {
  exit("Workspace not specified.");
}

$workspaceId = intval($_GET['workspace_id']);

$stmt = $conn->prepare("SELECT task, created_at FROM workspace_tasks WHERE workspace_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $workspaceId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  echo "<li class='list-group-item'>" . 
       htmlspecialchars($row['task']) . 
       " <small class='text-muted float-end'>" . 
       date('M d, h:i A', strtotime($row['created_at'])) . 
       "</small></li>";
}
?>
