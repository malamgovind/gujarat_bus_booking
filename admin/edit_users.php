<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET firstname=?, lastname=?, phone=?, email=? WHERE id=?");
    $stmt->bind_param("ssssi", $firstname, $lastname, $phone, $email, $id);

    if ($stmt->execute()) {
        header("Location: manage_users.php");
        exit();
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

$sql = "SELECT * FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/edit_users.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>✏️ Edit User</h2>
        <?php if (isset($error))
            echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="firstname" value="<?= htmlspecialchars($data['firstname']) ?>" required>
            <input type="text" name="lastname" value="<?= htmlspecialchars($data['lastname']) ?>" required>
            <input type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
            <button type="submit">Update User</button>
        </form>
        <a href="manage_users.php">← Back</a>
    </div>
</body>

</html>