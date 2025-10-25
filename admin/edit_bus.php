<?php
session_start();
include 'db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (!$type || !$id) {
    die("Invalid request.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'bus') {
        $sql = "UPDATE bus_data SET bus_name=?, from_district=?, to_district=?, departure_time=?, arrival_time=?, bus_type=?, kilometers=?, price=?, seats_available=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssidii",
            $_POST['bus_name'],
            $_POST['from_district'],
            $_POST['to_district'],
            $_POST['departure_time'],
            $_POST['arrival_time'],
            $_POST['bus_type'],
            $_POST['kilometers'],
            $_POST['price'],
            $_POST['seats_available'],
            $id
        );
        $stmt->execute();
        header("Location: manage_buses.php");
        exit();

    } elseif ($type === 'user') {
        $sql = "UPDATE users SET firstname=?, lastname=?, phone=?, email=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $_POST['firstname'],
            $_POST['lastname'],
            $_POST['phone'],
            $_POST['email'],
            $id
        );
        $stmt->execute();
        header("Location: manage_users.php");
        exit();
    }
}

if ($type === 'bus') {
    $stmt = $conn->prepare("SELECT * FROM bus_data WHERE id = ?");
} else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
}
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/edit_bus.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <h2>✏️ Edit <?= ucfirst($type) ?></h2>
        <form method="POST">
            <?php if ($type === 'bus'): ?>
                <input type="text" name="bus_name" value="<?= $data['bus_name'] ?>" required>
                <input type="text" name="from_district" value="<?= $data['from_district'] ?>" required>
                <input type="text" name="to_district" value="<?= $data['to_district'] ?>" required>
                <input type="time" name="departure_time" value="<?= $data['departure_time'] ?>" required>
                <input type="time" name="arrival_time" value="<?= $data['arrival_time'] ?>" required>
                <input type="text" name="bus_type" value="<?= $data['bus_type'] ?>" required>
                <input type="number" name="kilometers" value="<?= $data['kilometers'] ?>" required>
                <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required>
                <input type="number" name="seats_available" value="<?= $data['seats_available'] ?>" required>

            <?php elseif ($type === 'user'): ?>
                <input type="text" name="firstname" value="<?= $data['firstname'] ?>" required>
                <input type="text" name="lastname" value="<?= $data['lastname'] ?>" required>
                <input type="text" name="phone" value="<?= $data['phone'] ?>" required>
                <input type="email" name="email" value="<?= $data['email'] ?>" required>

            <?php else: ?>
                <p>Invalid type.</p>
            <?php endif; ?>
            <?php if (in_array($type, ['bus', 'user'])): ?>
                <button type="submit">Update <?= ucfirst($type) ?></button>
            <?php endif; ?>
        </form>
        <a href="<?= $type === 'bus' ? 'manage_buses.php' : 'manage_users.php' ?>">← Back</a>
    </div>
</body>

</html>