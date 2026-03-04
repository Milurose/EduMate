<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $workspace_id = intval($_POST['workspace_id']);
    $member_id = intval($_POST['member_id']);
    $current_user_id = $_SESSION['user_id'];
    
    // Check if current user is the workspace creator
    $checkStmt = $conn->prepare("
        SELECT created_by FROM workspaces WHERE id = ? AND created_by = ?
    ");
    $checkStmt->bind_param("ii", $workspace_id, $current_user_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows === 0) {
        $_SESSION['error'] = "You don't have permission to remove members from this workspace.";
        header("Location: workspace.php?workspace_id=" . $workspace_id);
        exit();
    }
    
    // Prevent removing the workspace creator
    if ($member_id === $current_user_id) {
        $_SESSION['error'] = "You cannot remove yourself as the workspace creator.";
        header("Location: workspace.php?workspace_id=" . $workspace_id);
        exit();
    }
    
    // Remove member from workspace_members table
    $removeStmt = $conn->prepare("
        DELETE FROM workspace_members 
        WHERE workspace_id = ? AND user_id = ?
    ");
    $removeStmt->bind_param("ii", $workspace_id, $member_id);
    
    if ($removeStmt->execute()) {
        $_SESSION['success'] = "Member successfully removed from workspace.";
    } else {
        $_SESSION['error'] = "Error removing member from workspace.";
    }
    
    $removeStmt->close();
    $checkStmt->close();
    
    header("Location: workspace.php?workspace_id=" . $workspace_id);
    exit();
} else {
    header("Location: ../dashboard.php");
    exit();
}
?>