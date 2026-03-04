<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['receiver_id'])) {
  header("Location: dashboard.php");
  exit;
}

$sender = $_SESSION['user_id'];
$receiver = intval($_POST['receiver_id']);

// Check if already exists
$check = $conn->prepare("SELECT id FROM friends WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)");
$check->bind_param("iiii", $sender, $receiver, $receiver, $sender);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
  $stmt = $conn->prepare("INSERT INTO friends (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
  $stmt->bind_param("ii", $sender, $receiver);
  $stmt->execute();
  $stmt->close();
}

// Get username for redirection
$nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$nameStmt->bind_param("i", $receiver);
$nameStmt->execute();
$nameStmt->bind_result($username);
$nameStmt->fetch();
$nameStmt->close();

$conn->close();
header("Location: public_profile.php?user=" . urlencode($username));
header("Location: public_profile.php?user=" . urlencode($username) . "&success=friend");
exit;


