<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'], $_GET['with'])) {
  exit("Unauthorized");
}

$userId = $_SESSION['user_id'];
$friendId = intval($_GET['with']);

$stmt = $conn->prepare("
  SELECT * FROM messages 
  WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
  ORDER BY created_at ASC
");
$stmt->bind_param("iiii", $userId, $friendId, $friendId, $userId);
$stmt->execute();
$result = $stmt->get_result();

while ($msg = $result->fetch_assoc()) {
  $isMe = $msg['sender_id'] == $userId;
  $bubbleClass = $isMe ? 'me' : 'them';
  echo "<div class='msg $bubbleClass'>";
  echo "<div class='bubble'>" . nl2br(htmlspecialchars($msg['message']));
  if (!empty($msg['attachment'])) {
    echo "<br><a href='uploads/" . htmlspecialchars($msg['attachment']) . "' target='_blank' class='btn btn-sm btn-outline-secondary mt-2'>📎 View Attachment</a>";
  }
  echo "</div>";
  echo "<div class='meta'>" . date('M d, h:i A', strtotime($msg['created_at']));
  if ($isMe && $msg['is_read']) {
    echo " <span class='seen-bubble'>Seen</span>";
  }
  echo "</div></div>";
}
$stmt->close();

// Optionally mark as read
$conn->query("UPDATE messages SET is_read = 1 WHERE receiver_id = $userId AND sender_id = $friendId AND is_read = 0");
?>
