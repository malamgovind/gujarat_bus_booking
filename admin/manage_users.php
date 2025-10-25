<?php
session_start();

include 'db.php';
$sql = "SELECT id, firstname, lastname, phone, email, create_ad FROM users ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/manage_users.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1>👤 Manage Users</h1>
        <a href="../admin/add_users.php?type=user" class="add-btn">+ Add New User</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['firstname']) ?></td>
                            <td><?= htmlspecialchars($row['lastname']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['create_ad']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="../admin/edit_users.php?type=user&id=<?= htmlspecialchars($row['id']) ?>"
                                        class="action-btn edit-btn">Edit</a>
                                    <a href="../admin/del_users.php?type=user&id=<?= htmlspecialchars($row['id']) ?>"
                                        class="action-btn delete-btn"
                                        onclick="return confirm('Are you sure to delete this user?');">Delete</a>
                                </div>
                            </td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>

        <a href="dashboard.php">← Back to Dashboard</a>
        <?php include 'footer.php'; ?>
    </div>

</body>

</html>