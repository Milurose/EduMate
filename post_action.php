<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) exit;

$uid = $_SESSION['user_id'];

if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
  $post_id = intval($_GET['id']);
  $conn->query("DELETE FROM posts WHERE id=$post_id AND user_id=$uid");
  $_SESSION['msg'] = "Post deleted successfully!";
  header("Location: dashboard.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
  $id = intval($_POST['post_id']);
  $title = $_POST['title'];
  $content = $_POST['content'];
  $category = $_POST['category'];
  $media = null;

  if (!empty($_FILES['media']['name'])) {
    $fname = uniqid() . "_" . basename($_FILES['media']['name']);
    move_uploaded_file($_FILES['media']['tmp_name'], "uploads/" . $fname);
    $media = $fname;
  }

  if ($media) {
    $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, category=?, media=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssssii", $title, $content, $category, $media, $id, $uid);
  } else {
    $stmt = $conn->prepare("UPDATE posts SET title=?, content=?, category=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $title, $content, $category, $id, $uid);
  }

  $stmt->execute();
  $stmt->close();

  $_SESSION['msg'] = "Post updated successfully!";
  header("Location: dashboard.php");
  exit;
}
?>
