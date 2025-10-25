<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(["success" => false, "message" => "Please login first."]);
    exit;
}

include 'db.php';

$email = $_SESSION['user']['email'];

$stmt = $conn->prepare("SELECT firstname, lastname, email, phone FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "firstname" => $row['firstname'],
        "lastname" => $row['lastname'],
        "email" => $row['email'],
        "phone" => $row['phone']
    ]);
} else {
    echo json_encode(["success" => false, "message" => "User not found."]);
}

$stmt->close();
$conn->close();
