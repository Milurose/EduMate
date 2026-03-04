<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

renderHeader("Notifications");

// Mark all as read
$conn->query("UPDATE notifications SET is_read = 1 WHERE user_id = $userId");

$result = $conn->prepare("SELECT type, message, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$result->bind_param("i", $userId);
$result->execute();
$res = $result->get_result();
?>

<style>
.notification-card {
    background: #fff;
    border-radius: 10px;
    padding: 1rem;
    box-shadow: 0 0 15px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
    transition: transform 0.2s;
}
.notification-card:hover {
    transform: scale(1.01);
}
.notification-icon {
    font-size: 1.3rem;
    margin-right: 12px;
}
.type-friend { color: #007bff; }
.type-collab { color: #28a745; }
.type-approval { color: #ffc107; }
.type-comment { color: #17a2b8; }
.time {
    font-size: 0.85rem;
    color: #888;
}
</style>

<div class="container mt-4">
    <h3><i class="fas fa-bell"></i> Notifications</h3>

    <?php if ($res->num_rows > 0): ?>
        <?php while ($row = $res->fetch_assoc()): ?>
            <?php
                $typeClass = "type-" . $row['type'];
                $icon = match($row['type']) {
                    'friend' => '<i class="fas fa-user-plus"></i>',
                    'collab' => '<i class="fas fa-handshake"></i>',
                    'approval' => '<i class="fas fa-check-circle"></i>',
                    'comment' => '<i class="fas fa-comment-dots"></i>',
                    default => '<i class="fas fa-info-circle"></i>',
                };
            ?>
            <div class="notification-card d-flex align-items-start">
                <div class="notification-icon <?= $typeClass ?>"><?= $icon ?></div>
                <div>
                    <div><?= htmlspecialchars($row['message']) ?></div>
                    <div class="time"><?= date("M d, Y h:i A", strtotime($row['created_at'])) ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info mt-4">No notifications yet.</div>
    <?php endif; ?>
</div>

<?php renderFooter(); ?>
