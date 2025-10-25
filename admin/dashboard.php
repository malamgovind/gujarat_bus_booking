<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/dashboard.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1>Welcome, Govind Sir 🧑‍💻</h1>

        <h3>Dashboard</h3>
        <ul class="dashboard-grid">
            <li><a href="manage_users.php">👤 Manage Users</a></li>
            <li><a href="manage_buses.php">🚌 Manage Buses</a></li>
            <li><a href="manage_bookings.php">📑 Manage Bookings</a></li>
            <li><a href="manage_feedback.php">💬 Manage Feedback</a></li>
        </ul>

        <a class="logout-link" href="logout.php">🚪 Logout</a>
        <?php include 'footer.php'; ?>
    </div>


</body>

</html>