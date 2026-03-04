<?php
session_start();
include '../db.php';

if (!isset($_POST['workspace_id'], $_POST['task'], $_SESSION['user_id'])) {
  http_response_code(400);
  exit('Invalid request.');
}

$workspaceId = intval($_POST['workspace_id']);
$task = trim($_POST['task']);

if ($task === '') {
  exit('Empty task.');
}

$stmt = $conn->prepare("INSERT INTO workspace_tasks (workspace_id, task, is_done, created_at) VALUES (?, ?, 0, NOW())");
$stmt->bind_param("is", $workspaceId, $task);
$stmt->execute();
$stmt->close();

echo 'Task added';
?>
