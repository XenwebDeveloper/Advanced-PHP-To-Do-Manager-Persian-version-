<?php
require_once "db.php";

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "error: empty";
    exit;
}

// check exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "error: exists";
    $stmt->close();
    exit;
}
$stmt->close();

// insert
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);
if ($stmt->execute()) {
    // set session
    $_SESSION['user_id'] = $stmt->insert_id;
    echo "success";
} else {
    error_log("Register error: " . $conn->error);
    echo "error: db";
}
$stmt->close();