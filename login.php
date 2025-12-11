<?php
require_once "db.php";
if (session_status() == PHP_SESSION_NONE) session_start();

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "خطا : نام کاربری یا رمز عبور باید وارد بشود.";
    exit;
}

$stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $username;
    echo "success";
} else {
    echo "خطا : حسابی با این مشخصات پیدا نشد";
}