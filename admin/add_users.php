<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($firstname && $lastname && $phone && $email && $password) {
        $stored_password = $password;

        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, phone, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $firstname, $lastname, $phone, $email, $stored_password);

        if ($stmt->execute()) {
            header("Location: manage_users.php");
            exit();
        } else {
            $error = "Error adding user: " . $conn->error;
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/add_users.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2>➕ Add User</h2>

        <?php if (isset($error)): ?>
            <p style="color:red; text-align:center;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="tel" name="phone" placeholder="Mobile Number" maxlength="10" pattern="[0-9]{10}"
                title="Enter a 10-digit phone number" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Add User</button>
        </form>

        <a href="manage_users.php">← Back</a>
    </div>

</body>

</html>