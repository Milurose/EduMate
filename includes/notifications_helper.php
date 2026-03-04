<?php
function addNotification($conn, $userId, $message) {
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
    $stmt->bind_param("is", $userId, $message);
    $stmt->execute();
    $stmt->close();
}
?>
