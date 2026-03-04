<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'], $_POST['receiver_id'])) {
  exit("Unauthorized");
}

$senderId = $_SESSION['user_id'];
$receiverId = intval($_POST['receiver_id']);
$message = trim($_POST['message'] ?? '');
$attachment = null;

// Handle attachment
if (!empty($_FILES['attachment']['name'])) {
  $file = $_FILES['attachment'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
  if (in_array($ext, $allowed)) {
    $filename = 'chat_' . time() . '_' . basename($file['name']);
    move_uploaded_file($file['tmp_name'], 'uploads/' . $filename);
    $attachment = $filename;
  }
}

$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, attachment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $senderId, $receiverId, $message, $attachment);
$stmt->execute();
$stmt->close();

echo "sent";
?>
