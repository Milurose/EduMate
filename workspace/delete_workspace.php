<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $workspace_id = intval($_POST['workspace_id']);
    $current_user_id = $_SESSION['user_id'];
    
    // Check if current user is the workspace creator
    $checkStmt = $conn->prepare("
        SELECT created_by FROM workspaces WHERE id = ? AND created_by = ?
    ");
    $checkStmt->bind_param("ii", $workspace_id, $current_user_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    
    if ($checkResult->num_rows === 0) {
        $_SESSION['error'] = "You don't have permission to delete this workspace.";
        header("Location: workspace.php?workspace_id=" . $workspace_id);
        exit();
    }
    
    // Begin transaction for data integrity
    $conn->begin_transaction();
    
    try {
        // Delete workspace files (optional: you might want to keep files)
        $deleteFilesStmt = $conn->prepare("DELETE FROM workspace_files WHERE workspace_id = ?");
        $deleteFilesStmt->bind_param("i", $workspace_id);
        $deleteFilesStmt->execute();
        $deleteFilesStmt->close();
        
        // Delete workspace tasks
        $deleteTasksStmt = $conn->prepare("DELETE FROM workspace_tasks WHERE workspace_id = ?");
        $deleteTasksStmt->bind_param("i", $workspace_id);
        $deleteTasksStmt->execute();
        $deleteTasksStmt->close();
        
        // Delete workspace messages
        $deleteMessagesStmt = $conn->prepare("DELETE FROM workspace_messages WHERE workspace_id = ?");
        $deleteMessagesStmt->bind_param("i", $workspace_id);
        $deleteMessagesStmt->execute();
        $deleteMessagesStmt->close();
        
        // Delete workspace members
        $deleteMembersStmt = $conn->prepare("DELETE FROM workspace_members WHERE workspace_id = ?");
        $deleteMembersStmt->bind_param("i", $workspace_id);
        $deleteMembersStmt->execute();
        $deleteMembersStmt->close();
        
        // Delete workspace invites
        $deleteInvitesStmt = $conn->prepare("DELETE FROM workspace_invites WHERE workspace_id = ?");
        $deleteInvitesStmt->bind_param("i", $workspace_id);
        $deleteInvitesStmt->execute();
        $deleteInvitesStmt->close();
        
        // Finally delete the workspace
        $deleteWorkspaceStmt = $conn->prepare("DELETE FROM workspaces WHERE id = ?");
        $deleteWorkspaceStmt->bind_param("i", $workspace_id);
        $deleteWorkspaceStmt->execute();
        $deleteWorkspaceStmt->close();
        
        // Commit transaction
        $conn->commit();
        
        $_SESSION['success'] = "Workspace deleted successfully.";
        header("Location: ../dashboard.php");
        exit();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error'] = "Error deleting workspace: " . $e->getMessage();
        header("Location: workspace.php?workspace_id=" . $workspace_id);
        exit();
    }
    
} else {
    header("Location: ../dashboard.php");
    exit();
}
?>