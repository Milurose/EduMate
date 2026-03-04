<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) exit();
$data = json_decode(file_get_contents('php://input'), true);
$post_id = intval($data['post_id'] ?? 0);
$user_id = $_SESSION['user_id'];
$action = $data['action'] === 'like' ? 'like' : 'unlike';

if ($action === 'like') {
  $stmt = $conn->prepare("INSERT IGNORE INTO likes (post_id, user_id) VALUES (?, ?)");
  $stmt->bind_param("ii", $post_id, $user_id);
  $stmt->execute();
  $stmt->close();
} else {
  $stmt = $conn->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
  $stmt->bind_param("ii", $post_id, $user_id);
  $stmt->execute();
  $stmt->close();
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

echo json_encode(['success' => true, 'like_count' => $count]);
