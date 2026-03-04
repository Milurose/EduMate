<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['user_id'])) {
  header("Location: login.php");
  exit();
}

$admin_id = $_SESSION['user_id'];

// Check if current user is admin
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

$faculty_id = intval($_POST['user_id']);
$approve = $conn->prepare("UPDATE users SET role = 'faculty' WHERE id = ?");
$approve->bind_param("i", $faculty_id);
$approve->execute();
$approve->close();

header("Location: admin_panel.php?approved=1");
exit();
?>
