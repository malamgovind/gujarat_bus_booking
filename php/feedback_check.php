<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($phone) && !empty($city) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO feedback (name, phone, city, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $phone, $city, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Feedback submitted successfully!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Database error: " . $stmt->error . "'); window.location.href='index.php';</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill all the fields!'); window.location.href='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}

$conn->close();
?>