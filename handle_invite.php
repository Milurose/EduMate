<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$userId = $_SESSION['user_id'];
$inviteId = $_POST['invite_id'];
$workspaceId = $_POST['workspace_id'];
$action = $_POST['action'];

if ($action === 'accept') {
  // Add to workspace_members
  $stmt = $conn->prepare("INSERT IGNORE INTO workspace_members (workspace_id, user_id) VALUES (?, ?)");
  $stmt->bind_param("ii", $workspaceId, $userId);
  $stmt->execute();

  // Update invite status
  $update = $conn->prepare("UPDATE workspace_invites SET status = 'accepted' WHERE id = ?");
  $update->bind_param("i", $inviteId);
  $update->execute();

  header("Location: workspace/workspace.php?workspace_id=$workspaceId");
  exit();
} elseif ($action === 'reject') {
  $update = $conn->prepare("UPDATE workspace_invites SET status = 'rejected' WHERE id = ?");
  $update->bind_param("i", $inviteId);
  $update->execute();
  header("Location: collab_requests.php");
  exit();
}
?>
