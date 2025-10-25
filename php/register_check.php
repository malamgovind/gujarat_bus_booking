<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php';
    $data = json_decode(file_get_contents("php://input"), true);

    $fname = trim($data['firstname'] ?? '');
    $lname = trim($data['lastname'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $email = trim($data['email'] ?? '');
    $password = trim($data['password'] ?? '');

    if (!$fname || !$lname || !$phone || !$email || !$password) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Email already registered."]);
        $stmt->close();
        exit;
    }
    $stmt->close();

    $insert = $conn->prepare("INSERT INTO users (firstname, lastname, phone, email, password) VALUES (?, ?, ?, ?, ?)");
    if (!$insert) {
        echo json_encode(["success" => false, "message" => "Prepare failed: " . $conn->error]);
        exit;
    }
    $insert->bind_param("sssss", $fname, $lname, $phone, $email, $password);

    if ($insert->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Register successful!",
            "your_password" => $password  
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Insert failed: " . $insert->error]);
    }

    $insert->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Only POST allowed."]);
}
