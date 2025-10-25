<?php
session_start();
include 'db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (!$type || !$id) {
    die("Invalid delete request.");
}

if ($type === 'bus') {
    $stmt = $conn->prepare("DELETE FROM bus_data WHERE id = ?");
    $redirect = 'manage_buses.php';
} elseif ($type === 'user') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $redirect = 'manage_users.php';
} else {
    die("Invalid type.");
}

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: $redirect");
exit();
