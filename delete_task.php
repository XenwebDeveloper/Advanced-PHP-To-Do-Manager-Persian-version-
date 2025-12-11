<?php
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo "error: not_logged_in";
    exit;
}

$uid = (int)$_SESSION['user_id'];
$task_id = (int)($_POST['id'] ?? 0);

if ($task_id <= 0) {
    echo "error: invalid_id";
    exit;
}

// Delete task only if it belongs to this user
$stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $task_id, $uid);
if ($stmt->execute()) {
    echo "success";
} else {
    echo "error: db";
}