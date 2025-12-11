<?php
session_start();

$servername = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "todo_app";

$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    error_log("DB connect error: " . $conn->connect_error);
    http_response_code(500);
    echo "error: db";
    exit;
}
$conn->set_charset("utf8mb4");