<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['post_id'])) {
  echo json_encode(['success' => false]);
  exit;
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id']);

// Toggle like
$check = $conn->prepare("SELECT * FROM likes WHERE user_id=? AND post_id=?");
$check->bind_param("ii", $user_id, $post_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
  $conn->query("DELETE FROM likes WHERE user_id=$user_id AND post_id=$post_id");
} else {
  $stmt = $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
  $stmt->bind_param("ii", $user_id, $post_id);
  $stmt->execute();
  $stmt->close();
}

$count = $conn->query("SELECT COUNT(*) AS cnt FROM likes WHERE post_id=$post_id")->fetch_assoc()['cnt'];
echo json_encode(['success' => true, 'like_count' => $count]);
