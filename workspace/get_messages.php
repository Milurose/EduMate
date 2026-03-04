<?php
session_start();
include '../db.php';

if (!isset($_GET['workspace_id'])) {
  exit("Workspace not specified.");
}

$workspaceId = intval($_GET['workspace_id']);

$stmt = $conn->prepare("
  SELECT messages.message, messages.created_at, users.name 
  FROM workspace_messages AS messages 
  JOIN users ON messages.sender_id = users.id 
  WHERE messages.workspace_id = ? 
  ORDER BY messages.created_at ASC
");
$stmt->bind_param("i", $workspaceId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
  echo "<div><strong>" . 
       htmlspecialchars($row['name']) . 
       ":</strong> " . 
       htmlspecialchars($row['message']) . 
       " <small class='text-muted'>" . 
       date('h:i A', strtotime($row['created_at'])) . 
       "</small></div>";
}
?>
