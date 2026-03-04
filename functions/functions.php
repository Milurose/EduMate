
<?php 
function addNotification($conn, $userId, $message, $type = 'general') {
    if (!$userId || empty($message)) return;

    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
    $stmt->bind_param("iss", $userId, $message, $type);
    $stmt->execute();
    $stmt->close();
}

?>
