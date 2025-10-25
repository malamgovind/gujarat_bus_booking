<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php';

    $data = json_decode(file_get_contents("php://input"), true);
    $email = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Email ane password nakho.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, firstname, lastname, phone, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'fname' => $user['firstname'],
                'lname' => $user['lastname'],
                'email' => $user['email'],
                'phone' => $user['phone']
            ];

            logLoginAttempt($conn, $email, 'success');

            $redirect = $_SESSION['redirect_after_login'] ?? 'profile.php';
            unset($_SESSION['redirect_after_login']);

            echo json_encode(['success' => true, 'redirect' => $redirect]);
        } else {
            logLoginAttempt($conn, $email, 'failed');
            echo json_encode(['success' => false, 'message' => 'Galat password.']);
        }
    } else {
        logLoginAttempt($conn, $email, 'failed');
        echo json_encode(['success' => false, 'message' => 'User register nathi.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

function logLoginAttempt($conn, $email, $status)
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $log = $conn->prepare("INSERT INTO login_logs (email, status, ip_address, user_agent) VALUES (?, ?, ?, ?)");
    $log->bind_param("ssss", $email, $status, $ip, $agent);
    $log->execute();
    $log->close();
}
