<?php
session_start();

include 'db.php';

$sql = "SELECT * FROM bus_data ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/manage_buses.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="text-align: center;
            margin-bottom: 25px;
            color: red;"> 🚌 Manage Buses</h1>
        <a href="../admin/add_bus.php?type=user" class="add-btn">+ Add New bus</a>


        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bus Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Type</th>
                    <th>KMs</th>
                    <th>Price (₹)</th>
                    <th>Seats</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($bus = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($bus['id']) ?></td>
                            <td><?= htmlspecialchars($bus['bus_name']) ?></td>
                            <td><?= htmlspecialchars($bus['from_district']) ?></td>
                            <td><?= htmlspecialchars($bus['to_district']) ?></td>
                            <td><?= htmlspecialchars($bus['departure_time']) ?></td>
                            <td><?= htmlspecialchars($bus['arrival_time']) ?></td>
                            <td><?= htmlspecialchars($bus['bus_type']) ?></td>
                            <td><?= htmlspecialchars($bus['kilometers']) ?></td>
                            <td><?= htmlspecialchars($bus['price']) ?></td>
                            <td><?= htmlspecialchars($bus['seats_available']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="edit_bus.php?type=bus&id=<?= htmlspecialchars($bus['id']) ?>"
                                        class="action-btn edit-btn">Edit</a>
                                    <a href="del_bus.php?type=bus&id=<?= htmlspecialchars($bus['id']) ?>"
                                        class="action-btn delete-btn"
                                        onclick="return confirm('Are you sure to delete this bus?');">Delete</a>
                                </div>
                            </td>

                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11">No buses found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php include 'footer.php'; ?>
    </div>

</body>

</html>