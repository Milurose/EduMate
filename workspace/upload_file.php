<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'], $_POST['workspace_id'], $_FILES['file'])) {
  exit("Invalid request.");
}

$workspaceId = intval($_POST['workspace_id']);
$userId = $_SESSION['user_id'];
$uploadDir = "../uploads/";
$filename = basename($_FILES["file"]["name"]);
$targetFile = $uploadDir . $filename;

// Save file to uploads folder
if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
  $stmt = $conn->prepare("INSERT INTO workspace_files (workspace_id, filename, uploaded_by, uploaded_at) VALUES (?, ?, ?, NOW())");
  $stmt->bind_param("isi", $workspaceId, $filename, $userId);
  if ($stmt->execute()) {
    $stmt->close();
    header("Location: workspace.php?workspace_id=$workspaceId");
    exit;
  } else {
    echo "Database insert failed: " . $stmt->error;
  }
} else {
  echo "File upload failed.";
}
?>
