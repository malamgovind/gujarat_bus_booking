<?php
session_start();
require_once "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
    header("Location: login.php?error=invalid");
    exit;
}

$sql = "SELECT id, username FROM admins WHERE username=? AND password=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $_SESSION['admin_id'] = $row['id'];
    $_SESSION['admin_username'] = $row['username'];
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: login.php?error=invalid");
    exit;
}