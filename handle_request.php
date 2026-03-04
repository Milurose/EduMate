<?php
session_start();
include 'db.php';
include 'includes/notifications_helper.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['action']) || !isset($_POST['request_id'])) {
    header("Location: friend_requests.php");
    exit;
}

$userId = $_SESSION['user_id'];
$requestId = intval($_POST['request_id']);
$action = $_POST['action'];

// Get request details: who sent it
$stmt = $conn->prepare("SELECT sender_id, receiver_id FROM friends WHERE id = ?");
$stmt->bind_param("i", $requestId);
$stmt->execute();
$stmt->bind_result($senderId, $receiverId);
$stmt->fetch();
$stmt->close();

// Make sure the logged-in user is the receiver
if ($receiverId !== $userId) {
    echo "<script>alert('Unauthorized request.'); window.location='friend_requests.php';</script>";
    exit;
}

if ($action === 'accept') {
    $stmt = $conn->prepare("UPDATE friends SET status = 'accepted' WHERE id = ?");
    $stmt->bind_param("i", $requestId);
    $stmt->execute();

    // Get receiver name
    $nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $nameStmt->bind_param("i", $receiverId);
    $nameStmt->execute();
    $nameStmt->bind_result($receiverName);
    $nameStmt->fetch();
    $nameStmt->close();

    // ✅ Send notification to sender
    if (!empty($senderId) && !empty($receiverName)) {
        addNotification($conn, $senderId, "$receiverName accepted your friend request", 'approval');
    }

} elseif ($action === 'reject') {
    $stmt = $conn->prepare("UPDATE friends SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $requestId);
    $stmt->execute();
}

header("Location: friend_requests.php");
exit;
