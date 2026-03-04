<?php
session_start();
include 'db.php';
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check admin
$is_admin = false;
$admin_stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$admin_stmt->bind_param("i", $_SESSION['user_id']);
$admin_stmt->execute();
$admin_stmt->bind_result($is_admin);
$admin_stmt->fetch();
$admin_stmt->close();

if (!$is_admin) {
    echo "<script>alert('Access denied.'); window.location='dashboard.php';</script>";
    exit();
}

renderHeader("Manage Comments");
?>
<style>
.table th, .table td {
    padding: 12px 15px;
    vertical-align: middle;
}
.table th {
    padding-top: 15px;
    padding-bottom: 15px;
    background-color: #2c3e50;
    color: white;
}
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,.02);
}
</style>


<div class="container my-4">
    <h2 class="mb-4">🗨 Manage Comments</h2>

    <?php
    // Fetch comments with post title and user name
    $sql = "
        SELECT comments.id AS comment_id,
               comments.comment,
               comments.created_at,
               posts.title AS post_title,
               users.name AS user_name
        FROM comments
        JOIN posts ON comments.post_id = posts.id
        JOIN users ON comments.user_id = users.id
        ORDER BY comments.created_at DESC
    ";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Post</th>
                        <th>User</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['post_title']) ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <form action="delete_comment.php" method="POST" onsubmit="return confirm('Delete this comment?');">
                                    <input type="hidden" name="comment_id" value="<?= $row['comment_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No comments found.</div>
    <?php endif; ?>
</div>

<?php
$conn->close();
renderFooter();
?>
