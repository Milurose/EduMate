<?php
session_start();
include 'db.php';
include 'layout.php';
include 'includes/notifications_helper.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
renderHeader("My Collaboration Requests");

$stmt = $conn->prepare("
  SELECT cr.project_title, cr.message, cr.status, u.name AS receiver_name
  FROM collab_requests cr
  JOIN users u ON cr.receiver_id = u.id
  WHERE cr.sender_id = ?
  ORDER BY cr.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>My Sent Collaboration Requests</h2>

<?php
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $statusBadge = match($row['status']) {
      'accepted' => "<span class='badge bg-success'>Accepted</span>",
      'rejected' => "<span class='badge bg-danger'>Rejected</span>",
      default => "<span class='badge bg-warning text-dark'>Pending</span>"
    };
    echo "<div style='margin-bottom:1rem; padding:1rem; border:1px solid #ccc; border-radius:5px;'>";
    echo "<strong>To:</strong> " . htmlspecialchars($row['receiver_name']) . "<br>";
    echo "<strong>Project:</strong> " . htmlspecialchars($row['project_title']) . "<br>";
    echo "<p>" . nl2br(htmlspecialchars($row['message'])) . "</p>";
    echo "<p>Status: $statusBadge</p>";
    echo "</div>";
  }
} else {
  echo "<p>You haven't sent any collaboration requests.</p>";
}

addNotification($conn, $receiverId, "{$senderName} sent you a collaboration request: '{$projectTitle}'.", "collab");


$stmt->close();
renderFooter();
?>
