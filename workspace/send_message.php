<?php
session_start();
include '../db.php';

if (!isset($_POST['workspace_id'], $_POST['message'], $_SESSION['user_id'])) {
  http_response_code(400);
  exit('Invalid request.');
}

$workspaceId = intval($_POST['workspace_id']);
$message = trim($_POST['message']);
$senderId = $_SESSION['user_id'];

if ($message === '') {
  exit('Empty message.');
}

$stmt = $conn->prepare("INSERT INTO workspace_messages (workspace_id, sender_id, message, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("iis", $workspaceId, $senderId, $message);
if (!$stmt->execute()) {
  die("Execute failed: " . $stmt->error);
}
$stmt->close();

echo 'Message sent';
?>
