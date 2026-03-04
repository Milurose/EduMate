<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['request_id']) || !isset($_POST['action'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$request_id = intval($_POST['request_id']);
$action = $_POST['action'];

// Get the collaboration request details
$requestStmt = $conn->prepare("
    SELECT cr.*, u.name as sender_name, u.email as sender_email 
    FROM collab_requests cr 
    JOIN users u ON cr.sender_id = u.id 
    WHERE cr.id = ? AND cr.receiver_id = ?
");
$requestStmt->bind_param("ii", $request_id, $user_id);
$requestStmt->execute();
$requestResult = $requestStmt->get_result();

if ($requestResult->num_rows === 0) {
    $_SESSION['error'] = "Collaboration request not found.";
    header("Location: collab_requests.php");
    exit();
}

$request = $requestResult->fetch_assoc();
$requestStmt->close();

if ($action === 'accept') {
    // Begin transaction for data integrity
    $conn->begin_transaction();
    
    try {
        // Step 1: Create new project
        $createProject = $conn->prepare("INSERT INTO projects (title, description, creator_id) VALUES (?, ?, ?)");
        $createProject->bind_param("ssi", $request['project_title'], $request['message'], $request['sender_id']);
        $createProject->execute();
        $projectId = $createProject->insert_id;
        $createProject->close();

        // Step 2: Create matching workspace for this project
        $createWorkspace = $conn->prepare("INSERT INTO workspaces (project_id, created_by) VALUES (?, ?)");
        $createWorkspace->bind_param("ii", $projectId, $request['sender_id']);
        $createWorkspace->execute();
        $workspaceId = $createWorkspace->insert_id;
        $createWorkspace->close();

        // Step 3: Add sender as creator in project_members
        $addCreator = $conn->prepare("INSERT INTO project_members (project_id, user_id, role) VALUES (?, ?, 'creator')");
        $addCreator->bind_param("ii", $projectId, $request['sender_id']);
        $addCreator->execute();
        $addCreator->close();

        // Step 4: Add receiver as member in project_members
        $addReceiver = $conn->prepare("INSERT INTO project_members (project_id, user_id, role) VALUES (?, ?, 'member')");
        $addReceiver->bind_param("ii", $projectId, $user_id);
        $addReceiver->execute();
        $addReceiver->close();

        // Step 5: Add sender to workspace_members as creator
        $addWsCreator = $conn->prepare("INSERT INTO workspace_members (workspace_id, user_id, role) VALUES (?, ?, 'creator')");
        $addWsCreator->bind_param("ii", $workspaceId, $request['sender_id']);
        $addWsCreator->execute();
        $addWsCreator->close();

        // Step 6: Add receiver to workspace_members as member
        $addWsReceiver = $conn->prepare("INSERT INTO workspace_members (workspace_id, user_id, role) VALUES (?, ?, 'member')");
        $addWsReceiver->bind_param("ii", $workspaceId, $user_id);
        $addWsReceiver->execute();
        $addWsReceiver->close();

        // Step 7: Update collaboration request status
        $updateReq = $conn->prepare("UPDATE collab_requests SET status = 'accepted' WHERE id = ?");
        $updateReq->bind_param("i", $request_id);
        $updateReq->execute();
        $updateReq->close();

        // Commit transaction
        $conn->commit();

        $_SESSION['success'] = "Collaboration request accepted! You can now access the workspace from your dashboard.";
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error'] = "Error accepting collaboration request: " . $e->getMessage();
    }
    
} elseif ($action === 'reject') {
    // Simply update the request status to rejected
    $updateReq = $conn->prepare("UPDATE collab_requests SET status = 'rejected' WHERE id = ?");
    $updateReq->bind_param("i", $request_id);
    $updateReq->execute();
    $updateReq->close();
    
    $_SESSION['success'] = "Collaboration request rejected.";
}

$conn->close();
header("Location: collab_requests.php");
exit();
?>
