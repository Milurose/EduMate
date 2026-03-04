<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['receiver_id'])) {
  header("Location: dashboard.php");
  exit;
}

$sender = $_SESSION['user_id'];
$receiver = intval($_POST['receiver_id']);
$title = trim($_POST['project_title']);
$message = trim($_POST['message']);

if (!$title || !$message) {
  header("Location: dashboard.php?error=missing-fields");
  exit;
}

// Handle file upload
$attachment_filename = null;
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    $file_extension = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
    
    // Check file type
    if (!in_array($file_extension, $allowed_types)) {
        // Get receiver's name for redirect
        $nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $nameStmt->bind_param("i", $receiver);
        $nameStmt->execute();
        $nameStmt->bind_result($username);
        $nameStmt->fetch();
        $nameStmt->close();
        
        header("Location: public_profile.php?user=" . urlencode($username) . "&error=invalid-file-type");
        exit;
    }
    
    // Check file size (5MB max)
    if ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
        // Get receiver's name for redirect
        $nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $nameStmt->bind_param("i", $receiver);
        $nameStmt->execute();
        $nameStmt->bind_result($username);
        $nameStmt->fetch();
        $nameStmt->close();
        
        header("Location: public_profile.php?user=" . urlencode($username) . "&error=file-too-large");
        exit;
    }
    
    // Generate unique filename
    $attachment_filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['attachment']['name']);
    $upload_path = "uploads/collab_attachments/" . $attachment_filename;
    
    // Create directory if it doesn't exist
    if (!is_dir("uploads/collab_attachments")) {
        mkdir("uploads/collab_attachments", 0755, true);
    }
    
    // Move uploaded file
    if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)) {
        // Get receiver's name for redirect
        $nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $nameStmt->bind_param("i", $receiver);
        $nameStmt->execute();
        $nameStmt->bind_result($username);
        $nameStmt->fetch();
        $nameStmt->close();
        
        header("Location: public_profile.php?user=" . urlencode($username) . "&error=upload-failed");
        exit;
    }
}

// Step 1: Check if request already exists
$checkReq = $conn->prepare("SELECT id FROM collab_requests WHERE sender_id = ? AND receiver_id = ? AND project_title = ? AND status = 'pending'");
$checkReq->bind_param("iis", $sender, $receiver, $title);
$checkReq->execute();
$checkReq->store_result();

if ($checkReq->num_rows === 0) {
  // Step 2: Insert new collaboration request WITHOUT creating project/workspace
  // The project and workspace will be created only when the request is accepted
  $insertReq = $conn->prepare("INSERT INTO collab_requests (sender_id, receiver_id, project_title, message, status, attachment_filename) VALUES (?, ?, ?, ?, 'pending', ?)");
  $insertReq->bind_param("iisss", $sender, $receiver, $title, $message, $attachment_filename);
  $insertReq->execute();
  $insertReq->close();
}
$checkReq->close();

// Step 3: Redirect
$nameStmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
$nameStmt->bind_param("i", $receiver);
$nameStmt->execute();
$nameStmt->bind_result($username);
$nameStmt->fetch();
$nameStmt->close();

$conn->close();
header("Location: public_profile.php?user=" . urlencode($username) . "&success=collab");
exit;
?>