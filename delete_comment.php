<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check admin
$is_admin = false;
$admin_stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$admin_stmt->bind_param("i", $_SESSION['user_id']);
$admin_stmt->execute();
$admin_stmt->bind_result($is_admin);
$admin_stmt->fetch();
$admin_stmt->close();

if (!$is_admin) {
    echo "<script>alert('Access denied.'); window.location='dashboard.php';</script>";
    exit();
}

if (isset($_POST['comment_id'])) {
    $comment_id = intval($_POST['comment_id']);
    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->bind_param("i", $comment_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: admin_comments.php");
exit();
?>



