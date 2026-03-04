<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
renderHeader("Collaboration Requests");

// ====== Fetch collab_requests (project invites) ======
$projectStmt = $conn->prepare("
  SELECT cr.id, cr.project_title, cr.message, cr.status, cr.attachment_filename, u.name AS sender_name, u.email AS sender_email
  FROM collab_requests cr 
  JOIN users u ON cr.sender_id = u.id 
  WHERE cr.receiver_id = ? AND cr.status = 'pending'
");
$projectStmt->bind_param("i", $user_id);
$projectStmt->execute();
$projectResult = $projectStmt->get_result();

// ====== Fetch workspace_invites ======
$workspaceStmt = $conn->prepare("
  SELECT wi.id, wi.workspace_id, wi.status, u.name AS sender_name, u.email AS sender_email,
         p.title AS project_title
  FROM workspace_invites wi
  JOIN users u ON wi.sender_id = u.id
  JOIN workspaces w ON wi.workspace_id = w.id
  JOIN projects p ON w.project_id = p.id
  WHERE wi.receiver_id = ? AND wi.status = 'pending'
");
$workspaceStmt->bind_param("i", $user_id);
$workspaceStmt->execute();
$workspaceResult = $workspaceStmt->get_result();
?>

<h2>Incoming Collaboration Requests</h2>

<style>
  button {
    padding: 6px 12px;
    margin: 4px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }
  button[name="action"][value="accept"] {
    background-color: #28a745;
    color: white;
  }
  button[name="action"][value="reject"] {
    background-color: #dc3545;
    color: white;
  }
  .invite-card {
    margin-bottom: 1rem;
    padding: 1rem;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: #fdfdfd;
  }
  .user-link {
    color: #3498db;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
  }
  .user-link:hover {
    color: #2980b9;
    text-decoration: underline;
  }
  .attachment-link {
    display: inline-block;
    padding: 5px 10px;
    background: #e9ecef;
    border-radius: 4px;
    text-decoration: none;
    color: #495057;
    margin-top: 8px;
  }
  .attachment-link:hover {
    background: #dee2e6;
    color: #212529;
  }
  .file-preview {
    max-width: 200px;
    margin-top: 10px;
  }
  .file-preview img {
    max-width: 100%;
    max-height: 150px;
  }
</style>

<!-- === Project Collab Requests === -->
<?php if ($projectResult->num_rows > 0): ?>
  <h4>📌 Project Invitations</h4>
  <?php while ($row = $projectResult->fetch_assoc()): ?>
    <div class="invite-card">
      <strong>From:</strong> 
      <a href="public_profile.php?email=<?= urlencode($row['sender_email']) ?>" class="user-link">
        <?= htmlspecialchars($row['sender_name']) ?>
      </a><br>
      <strong>Project:</strong> <?= htmlspecialchars($row['project_title']) ?><br>
      <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
      
      <!-- Attachment Section -->
      <?php if (!empty($row['attachment_filename'])): ?>
        <div class="mt-3">
          <strong>📎 Attached File:</strong><br>
          <?php
          $file_path = "uploads/collab_attachments/" . $row['attachment_filename'];
          $file_extension = strtolower(pathinfo($row['attachment_filename'], PATHINFO_EXTENSION));
          $is_image = in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif']);
          ?>
          
          <?php if ($is_image): ?>
            <div class="file-preview">
              <img src="<?= $file_path ?>" alt="Attachment Preview" class="img-thumbnail">
            </div>
          <?php endif; ?>
          
          <a href="<?= $file_path ?>" target="_blank" class="attachment-link" download>
            📄 Download <?= strtoupper($file_extension) ?> File
          </a>
        </div>
      <?php endif; ?>
      
      <form method="POST" action="handle_collab_request.php" class="mt-3">
        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
        <button name="action" value="accept">Accept</button>
        <button name="action" value="reject">Reject</button>
      </form>
    </div>
  <?php endwhile; ?>
<?php endif; ?>

<!-- === Workspace Invites === -->
<?php if ($workspaceResult->num_rows > 0): ?>
  <h4>🧑‍🤝‍🧑 Workspace Invites</h4>
  <?php while ($row = $workspaceResult->fetch_assoc()): ?>
    <div class="invite-card">
      <strong>From:</strong> 
      <a href="public_profile.php?email=<?= urlencode($row['sender_email']) ?>" class="user-link">
        <?= htmlspecialchars($row['sender_name']) ?>
      </a><br>
      <strong>Project:</strong> <?= htmlspecialchars($row['project_title']) ?><br>
      <p>You've been invited to join this workspace.</p>
      <form method="POST" action="handle_invite.php">
        <input type="hidden" name="invite_id" value="<?= $row['id'] ?>">
        <input type="hidden" name="workspace_id" value="<?= $row['workspace_id'] ?>">
        <button name="action" value="accept">Accept</button>
        <button name="action" value="reject">Reject</button>
      </form>
    </div>
  <?php endwhile; ?>
<?php endif; ?>

<?php
if ($projectResult->num_rows === 0 && $workspaceResult->num_rows === 0) {
  echo "<p>No pending collaboration requests or invites.</p>";
}

$projectStmt->close();
$workspaceStmt->close();

renderFooter();
?>