<?php
session_start();


include 'db.php';
$sql = "
    SELECT 
        b.id,
        u.firstname, u.lastname,
        bus.bus_name,
        b.from_district, b.to_district,
        b.travel_date, b.kilometers,
        b.seats_booked, b.total_price,
        b.payment_method, b.booking_time
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN bus_data bus ON b.bus_id = bus.id
    ORDER BY b.id DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/manage_bookings.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="text-align: center;
            margin-bottom: 25px;
            color: red;">📑 Manage Bookings</h1>


        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Bus</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Date</th>
                    <th>KMs</th>
                    <th>Seats</th>
                    <th>Total ₹</th>
                    <th>Payment</th>
                    <th>Booked At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($booking = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['id']) ?></td>
                            <td><?= htmlspecialchars($booking['firstname'] . ' ' . $booking['lastname']) ?></td>
                            <td><?= htmlspecialchars($booking['bus_name']) ?></td>
                            <td><?= htmlspecialchars($booking['from_district']) ?></td>
                            <td><?= htmlspecialchars($booking['to_district']) ?></td>
                            <td><?= htmlspecialchars($booking['travel_date']) ?></td>
                            <td><?= htmlspecialchars($booking['kilometers']) ?></td>
                            <td><?= htmlspecialchars($booking['seats_booked']) ?></td>
                            <td><?= htmlspecialchars($booking['total_price']) ?></td>
                            <td><?= htmlspecialchars($booking['payment_method']) ?></td>
                            <td><?= htmlspecialchars($booking['booking_time']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php include 'footer.php'; ?>
    </div>

</body>

</html>