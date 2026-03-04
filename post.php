<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $content = trim($_POST['content']);
  $category = trim($_POST['category']);
  $user_id = $_SESSION['user_id'];

  if ($title && $content && $category) {
    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $title, $content, $category);

    if ($stmt->execute()) {
      echo "<script>alert('Post submitted successfully.'); window.location='dashboard.php';</script>";
    } else {
      echo "<script>alert('Something went wrong. Try again.'); window.location='dashboard.php';</script>";
    }
    $stmt->close();
  } else {
    echo "<script>alert('Please fill in all fields.'); window.location='dashboard.php';</script>";
  }

  $conn->close();
} else {
  header("Location: dashboard.php");
  exit();
}
?>
