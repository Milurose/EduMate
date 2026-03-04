<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Unauthorized");
}

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("
    SELECT id, name, email, COALESCE(profile_pic, 'default.png') as profile_pic
    FROM users 
    WHERE (name LIKE ? OR email LIKE ?) AND id != ?
    LIMIT 10
");
$like = "%$q%";
$stmt->bind_param("ssi", $like, $like, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

header('Content-Type: application/json');
echo json_encode($users);
