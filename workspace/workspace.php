<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: ../login.php");
  exit();
}

$userId = $_SESSION['user_id'];
$workspaceId = $_GET['workspace_id'] ?? null;

if (!$workspaceId) {
  echo "<script>alert('No workspace selected.'); window.location='../dashboard.php';</script>";
  exit;
}

// ✅ Access control
$stmt = $conn->prepare("SELECT 1 FROM workspace_members WHERE workspace_id = ? AND user_id = ?");
$stmt->bind_param("ii", $workspaceId, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<script>alert('Access denied to this workspace.'); window.location='../dashboard.php';</script>";
  exit;
}
$stmt->close();

// Check if current user is workspace creator
$creatorStmt = $conn->prepare("SELECT created_by FROM workspaces WHERE id = ?");
$creatorStmt->bind_param("i", $workspaceId);
$creatorStmt->execute();
$creatorResult = $creatorStmt->get_result();
$isCreator = false;

if ($creatorResult->num_rows > 0) {
    $workspaceData = $creatorResult->fetch_assoc();
    $isCreator = ($workspaceData['created_by'] == $userId);
}
$creatorStmt->close();
?>

<!-- UI + CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="../style.css">

<style>
  body { background: #f1f4f9; font-family: 'Segoe UI', sans-serif; }
  .sidebar { background: #1e293b; min-height: 100vh; color: white; padding: 1rem; }
  .sidebar a { color: #ccc; text-decoration: none; display: block; margin: 1rem 0; }
  .sidebar a:hover { color: white; }
  .chat-box, .task-box, .file-box { background: white; border-radius: 10px; padding: 1rem; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
  .chat-messages { max-height: 300px; overflow-y: auto; margin-bottom: 1rem; }
  .search-results { border: 1px solid #ccc; background: #fff; position: absolute; width: calc(100% - 40px); max-height: 200px; overflow-y: auto; display: none; z-index: 999; }
  .search-results div { padding: 8px; cursor: pointer; display: flex; align-items: center; }
  .search-results div:hover { background: #f0f0f0; }
  .search-results img { width: 30px; height: 30px; border-radius: 50%; margin-right: 10px; }
  .members-list { max-height: 400px; overflow-y: auto; }
  .member-item { display: flex; justify-content: between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
  .member-info { flex: 1; }
  .remove-btn { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
  .remove-btn:hover { background: #c82333; }
  .delete-workspace-btn { background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; margin-top: 10px; width: 100%; }
  .delete-workspace-btn:hover { background: #c82333; }
</style>

<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 sidebar">
      <h4><i class="fas fa-users"></i> Workspace</h4>
      <a href="../dashboard.php">🏠 Dashboard</a>
      <a href="workspace.php?workspace_id=<?= $workspaceId ?>" class="fw-bold">📁 This Workspace</a>
      
      <!-- Workspace Members Section -->
      <div class="mt-4">
        <h6>👥 Members</h6>
        <div class="members-list">
          <?php
          // Fetch workspace members
          $membersStmt = $conn->prepare("
              SELECT u.id, u.name, u.email, u.profile_pic 
              FROM workspace_members wm 
              JOIN users u ON wm.user_id = u.id 
              WHERE wm.workspace_id = ?
              ORDER BY u.name
          ");
          $membersStmt->bind_param("i", $workspaceId);
          $membersStmt->execute();
          $membersResult = $membersStmt->get_result();
          
          while ($member = $membersResult->fetch_assoc()):
          ?>
            <div class="member-item">
              <div class="member-info">
                <small>
                  <img src="../uploads/<?= !empty($member['profile_pic']) ? htmlspecialchars($member['profile_pic']) : 'default.png' ?>" 
                       alt="Profile" style="width: 20px; height: 20px; border-radius: 50%; object-fit: cover;">
                  <?= htmlspecialchars($member['name']) ?>
                </small>
              </div>
              <?php if ($isCreator && $member['id'] != $userId): ?>
                <form method="POST" action="remove_workspace_member.php" class="d-inline" 
                      onsubmit="return confirm('Are you sure you want to remove <?= htmlspecialchars($member['name']) ?> from this workspace?');">
                  <input type="hidden" name="workspace_id" value="<?= $workspaceId ?>">
                  <input type="hidden" name="member_id" value="<?= $member['id'] ?>">
                  <button type="submit" class="remove-btn" title="Remove Member">
                    ×
                  </button>
                </form>
              <?php endif; ?>
            </div>
          <?php endwhile; 
          $membersStmt->close();
          ?>
        </div>
      </div>
      
      <!-- Delete Workspace Button (Only for Creator) -->
      <?php if ($isCreator): ?>
        <div class="mt-4">
          <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteWorkspaceModal">
            🗑️ Delete Workspace
          </button>
        </div>
      <?php endif; ?>
      
      <a href="../logout.php">🚪 Logout</a>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#inviteModal">Invite User</button>
    </div>

    <!-- Delete Workspace Modal -->
    <?php if ($isCreator): ?>
    <div class="modal fade" id="deleteWorkspaceModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">⚠️ Delete Workspace</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <p class="text-danger"><strong>Warning: This action cannot be undone!</strong></p>
            <p>Are you sure you want to delete this workspace? This will permanently remove:</p>
            <ul>
              <li>All workspace members</li>
              <li>All chat messages</li>
              <li>All tasks</li>
              <li>All shared files</li>
            </ul>
            <p>To confirm deletion, type <strong>"DELETE"</strong> below:</p>
            <input type="text" class="form-control" id="confirmDeleteInput" placeholder="Type DELETE to confirm">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <form method="POST" action="delete_workspace.php" id="deleteWorkspaceForm">
              <input type="hidden" name="workspace_id" value="<?= $workspaceId ?>">
              <button type="submit" class="btn btn-danger" id="confirmDeleteBtn" disabled>Permanently Delete Workspace</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Invite Modal -->
    <div class="modal fade" id="inviteModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Invite User</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body position-relative">
            <input type="hidden" id="workspace_id" value="<?= $workspaceId ?>">
            <label for="searchUser" class="form-label">Search by Name or Email</label>
            <input type="text" class="form-control" id="searchUser" placeholder="Enter Name or Email" autocomplete="off">
            <div id="searchResults" class="search-results"></div>
          </div>
          <div class="modal-footer">
            <button id="sendInvite" class="btn btn-success" disabled>Send Invite</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9 p-4">
      <h3 class="mb-4">🧑‍🤝‍🧑 Collaboration Workspace</h3>
      
      <!-- Success/Error Messages -->
      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $_SESSION['success'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
      <?php endif; ?>
      
      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $_SESSION['error'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
      <?php endif; ?>
      
      <div class="row g-4">
        <!-- Chat -->
        <div class="col-md-6">
          <div class="chat-box">
            <h5>💬 Chat</h5>
            <div id="chat-messages" class="chat-messages border p-2 rounded bg-light mb-2"></div>
            <form id="chat-form">
              <input type="hidden" name="workspace_id" value="<?= $workspaceId ?>">
              <div class="input-group">
                <input type="text" name="message" class="form-control" placeholder="Type a message..." required>
                <button class="btn btn-primary">Send</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Tasks -->
        <div class="col-md-6">
          <div class="task-box">
            <h5>✅ Tasks</h5>
            <form id="task-form" class="mb-3">
              <input type="text" name="task" class="form-control" placeholder="New task..." required>
              <input type="hidden" name="workspace_id" value="<?= $workspaceId ?>">
              <button class="btn btn-success mt-2">Add</button>
            </form>
            <ul id="task-list" class="list-group"></ul>
          </div>
        </div>

        <!-- Files -->
        <div class="col-md-12">
          <div class="file-box">
            <h5>📂 File Sharing</h5>
            <form action="upload_file.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="workspace_id" value="<?= $workspaceId ?>">
              <div class="input-group">
                <input type="file" name="file" class="form-control" required>
                <button type="submit" class="btn btn-secondary">Upload</button>
              </div>
            </form>
            <hr>
            <h6>Shared Files:</h6>
            <div class="row">
              <?php
              $res = $conn->prepare("SELECT filename FROM workspace_files WHERE workspace_id = ?");
              $res->bind_param("i", $workspaceId);
              $res->execute();
              $res->bind_result($filename);
              while ($res->fetch()):
                $filePath = "../uploads/" . $filename;
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
              ?>
                <div class="col-md-3 mb-3 text-center">
                  <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                    <img src="<?= $filePath ?>" class="img-fluid rounded preview-image" style="max-height: 150px; cursor: pointer;" data-full="<?= $filePath ?>">
                    <br><small><?= $filename ?></small>
                  <?php else: ?>
                    <div class="border rounded p-2 bg-light">
                      📄 <a href="<?= $filePath ?>" target="_blank"><?= $filename ?></a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endwhile; $res->close(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Image Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" src="" class="img-fluid" alt="Preview">
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script>
let selectedUserId = null;

// Delete workspace confirmation
$(document).ready(function() {
    $('#confirmDeleteInput').on('input', function() {
        if ($(this).val().toUpperCase() === 'DELETE') {
            $('#confirmDeleteBtn').prop('disabled', false);
        } else {
            $('#confirmDeleteBtn').prop('disabled', true);
        }
    });
});

$("#searchUser").on("keyup", function(){
    let query = $(this).val().trim();
    if(query.length < 2){
        $("#searchResults").hide();
        return;
    }
    $.get("search_users.php", { q: query }, function(data){
        let results = $("#searchResults");
        results.empty();
        if(data.length > 0){
            data.forEach(user => {
                let div = $("<div>").html(
                    `<img src="../uploads/${user.profile_pic}">
                     <span>${user.name} (${user.email})</span>`
                );
                div.on("click", function(){
                    $("#searchUser").val(`${user.name} (${user.email})`);
                    selectedUserId = user.id;
                    results.hide();
                    $("#sendInvite").prop("disabled", false);
                });
                results.append(div);
            });
            results.show();
        } else {
            results.html("<div>No users found</div>").show();
        }
    }, "json");
});

$("#sendInvite").on("click", function(){
    if(!selectedUserId) return;
    $.post("send_invite.php", {
        receiver_id: selectedUserId,
        workspace_id: $("#workspace_id").val()
    }, function(msg){
        alert(msg);
        $("#searchUser").val("");
        selectedUserId = null;
        $("#sendInvite").prop("disabled", true);
    });
});

// Chat
function loadChat() {
  $.get("get_messages.php?workspace_id=<?= $workspaceId ?>", function(data) {
    $("#chat-messages").html(data);
  });
}
loadChat();
setInterval(loadChat, 3000);

$("#chat-form").submit(function(e) {
  e.preventDefault();
  $.post("send_message.php", $(this).serialize(), function() {
    loadChat();
    $("#chat-form input[name=message]").val('');
  });
});

// Tasks
function loadTasks() {
  $.get("get_tasks.php?workspace_id=<?= $workspaceId ?>", function(data) {
    $("#task-list").html(data);
  });
}
loadTasks();
setInterval(loadTasks, 5000);

$("#task-form").submit(function(e) {
  e.preventDefault();
  $.post("add_task.php", $(this).serialize(), function() {
    loadTasks();
    $("#task-form input[name=task]").val('');
  });
});

// Image preview
$(document).on('click', '.preview-image', function() {
  $('#modalImage').attr('src', $(this).data('full'));
  $('#imagePreviewModal').modal('show');
});
</script>
