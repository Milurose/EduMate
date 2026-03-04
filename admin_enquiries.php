<?php
session_start();
include 'db.php';
include 'layout.php';

renderHeader("Contact Enquiries");

// Admin check
$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
  header("Location: login.php");
  exit;
}

$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if (!$is_admin) {
  echo "<script>alert('Access denied.'); window.location='dashboard.php';</script>";
  exit;
}

// Fetch enquiries
$result = $conn->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC");
?>

<style>
  .table-container {
    max-width: 900px;
    margin: 2rem auto;
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
  }

  h2 {
    color: #ff7200;
    margin-bottom: 1.5rem;
  }

  table {
    width: 100%;
  }

  .table th {
    background: #f8f9fa;
    text-align: left;
  }

  .message-cell {
    white-space: pre-wrap;
    word-wrap: break-word;
    max-width: 350px;
  }
</style>

<div class="table-container">
  <h2><i class="fas fa-inbox"></i> Contact Form Enquiries</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><a href="mailto:<?= htmlspecialchars($row['email']) ?>"><?= htmlspecialchars($row['email']) ?></a></td>
              <td class="message-cell"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
              <td><?= date("d M Y, h:i A", strtotime($row['submitted_at'])) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-muted">No enquiries yet.</p>
  <?php endif; ?>
</div>

<?php renderFooter(); ?>
