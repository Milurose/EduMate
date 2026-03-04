<?php
include 'db.php';

$result = $conn->query("SELECT COUNT(*) as count FROM posts");
$row = $result->fetch_assoc();

echo $row['count'];
$conn->close();
?>
