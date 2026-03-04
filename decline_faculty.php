<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['user_id'])) {
  header("Location: login.php");
  exit();
}

$admin_id = $_SESSION['user_id'];

// Verify admin
$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "<script>alert('Access denied.'); window.location='dashboard.php';</script>";
  exit;
}

$user_id = intval($_POST['user_id']);

// Clear the faculty_id_card to mark as declined
$update = $conn->prepare("UPDATE users SET faculty_id_card = NULL WHERE id = ?");
$update->bind_param("i", $user_id);
$update->execute();
$update->close();

header("Location: admin_panel.php?declined=1");
exit();
