<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Unauthorized");
}

$workspaceId = intval($_POST['workspace_id'] ?? 0);
$receiverId  = intval($_POST['receiver_id'] ?? 0);
$senderId    = $_SESSION['user_id'];

if ($workspaceId <= 0 || $receiverId <= 0) {
    exit("❌ Invalid request");
}

// Prevent duplicate pending invites
$check = $conn->prepare("
    SELECT id FROM workspace_invites 
    WHERE workspace_id = ? AND receiver_id = ? AND status = 'pending'
");
$check->bind_param("ii", $workspaceId, $receiverId);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    exit("⚠ Invite already sent to this user.");
}
$check->close();

// Insert invite
$stmt = $conn->prepare("
    INSERT INTO workspace_invites (workspace_id, sender_id, receiver_id, status) 
    VALUES (?, ?, ?, 'pending')
");
$stmt->bind_param("iii", $workspaceId, $senderId, $receiverId);

if ($stmt->execute()) {
    echo "✅ Invite sent successfully!";
} else {
    echo "❌ Failed to send invite.";
}
$stmt->close();
