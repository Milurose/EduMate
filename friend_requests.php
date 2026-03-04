<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  echo "<script>window.location='login.php';</script>";
  exit;
}

$currentUser = $_SESSION['user_id'];
renderHeader("Friend Requests");
?>

<h2>Incoming Friend Requests</h2>

<?php
$stmt = $conn->prepare("
  SELECT f.id, u.name, u.profile_pic 
  FROM friends f 
  JOIN users u ON f.sender_id = u.id 
  WHERE f.receiver_id = ? AND f.status = 'pending'
");
$stmt->bind_param("i", $currentUser);
$stmt->execute();
$requests = $stmt->get_result();

if ($requests->num_rows > 0) {
  while ($row = $requests->fetch_assoc()) {
    $reqId = $row['id'];
    $senderName = htmlspecialchars($row['name']);
    $senderPic = !empty($row['profile_pic']) ? $row['profile_pic'] : 'default.png';
    $senderPicPath = 'uploads/' . htmlspecialchars($senderPic);

    echo "<div style='margin: 1rem 0; display: flex; align-items: center; gap: 10px;'>
            <img src='$senderPicPath' style='width: 50px; height: 50px; border-radius: 50%; object-fit: cover;'>
            <strong>$senderName</strong>
            <form method='POST' action='handle_request.php' style='margin-left: auto;'>
              <input type='hidden' name='request_id' value='$reqId'>
              <button name='action' value='accept'>Accept</button>
              <button name='action' value='decline' style='background: gray; color: white;'>Decline</button>
            </form>
          </div><hr>";
  }
} else {
  echo "<p>No pending friend requests.</p>";
}



$stmt->close();
$conn->close();
renderFooter();
?>
