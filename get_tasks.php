<?php
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}
$uid = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, title, description, created_at FROM tasks WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$tasks = $res->fetch_all(MYSQLI_ASSOC);
echo json_encode($tasks);