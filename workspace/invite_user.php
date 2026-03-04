<?php
session_start();
include '../db.php';

$sender_id = $_SESSION['user_id'];
$workspace_id = $_POST['workspace_id'];
$search_input = trim($_POST['search_user']);

// Find user by ID or name
$query = $conn->prepare("SELECT id FROM users WHERE id = ? OR name = ?");
$query->bind_param("is", $search_input, $search_input);
$query->execute();
$res = $query->get_result();

if ($res->num_rows === 0) {
  echo "User not found.";
  exit();
}

$user = $res->fetch_assoc();
$receiver_id = $user['id'];

// Prevent self-invite
if ($receiver_id == $sender_id) {
  echo "You can't invite yourself.";
  exit();
}

// Check if already invited
$check = $conn->prepare("SELECT id FROM workspace_invites WHERE workspace_id = ? AND receiver_id = ? AND status = 'pending'");
$check->bind_param("ii", $workspace_id, $receiver_id);
$check->execute();
$checkRes = $check->get_result();

if ($checkRes->num_rows > 0) {
  echo "User already invited.";
  exit();
}

// Insert invite
$insert = $conn->prepare("INSERT INTO workspace_invites (workspace_id, sender_id, receiver_id) VALUES (?, ?, ?)");
$insert->bind_param("iii", $workspace_id, $sender_id, $receiver_id);
if ($insert->execute()) {
  header("Location: workspace.php?workspace_id=$workspace_id&invite=success");
} else {
  echo "Invite failed: " . $insert->error;
}


header("Location: workspace.php?workspace_id=$workspace_id&invite=success");
