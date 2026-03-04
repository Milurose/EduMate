<?php
session_start();
include 'db.php';
include 'includes/notifications_helper.php';

if (!isset($_SESSION['user_id'])) exit;

$userId = $_SESSION['user_id'];

// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'], $_POST['comment'])) {
    $postId = intval($_POST['post_id']);
    $comment = trim($_POST['comment']);

    if ($comment !== '') {
        // Insert comment into DB
        $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $postId, $userId, $comment);
        $stmt->execute();
        $stmt->close();

        // Get the post author's ID
        $stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        $stmt->bind_result($postAuthorId);
        $stmt->fetch();
        $stmt->close();

        // Get the commenter's name
        $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($commenterName);
        $stmt->fetch();
        $stmt->close();

        // Send notification only if commenter isn't the post author
        if ($postAuthorId != $userId) {
            $message = "$commenterName commented on your post.";
            addNotification($conn, $postAuthorId, $message, 'comment');
        }
    }
}

// Fetch and display comments for the post
if (isset($_GET['post_id']) || isset($_POST['post_id'])) {
    $postId = intval($_GET['post_id'] ?? $_POST['post_id']);

    $stmt = $conn->prepare("
        SELECT c.comment, c.created_at, u.name, u.profile_pic, u.role, u.is_admin 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.post_id = ? 
        ORDER BY c.created_at DESC
    ");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $comment = nl2br(htmlspecialchars($row['comment']));
        $pic = htmlspecialchars($row['profile_pic'] ?: 'default.png');
        $isFaculty = ($row['role'] === 'faculty' || $row['is_admin'] == 1);
        
        // Add verification tick for faculty
        $verificationBadge = $isFaculty 
            ? ' <i class="fas fa-check-circle text-primary" data-bs-toggle="tooltip" title="Verified Faculty"></i>' 
            : '';

        echo "<div class='d-flex align-items-start mb-2'>
                <img src='uploads/$pic' width='30' height='30' class='rounded-circle me-2'>
                <div>
                    <strong>$name$verificationBadge</strong><br>
                    <small>$comment</small>
                </div>
              </div>";
    }

    $stmt->close();
}
?>
