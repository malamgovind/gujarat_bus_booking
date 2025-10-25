<?php
session_start();
include 'db.php';

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';
$bus_type = $_GET['bus_type'] ?? '';

// Base query
$sql = "SELECT * FROM bus_data WHERE from_district = ? AND to_district = ?";
$params = [$from, $to];
$types = "ss";

// Add bus_type filter if provided
if (!empty($bus_type)) {
    $sql .= " AND LOWER(bus_type) = ?";
    $params[] = strtolower($bus_type);
    $types .= "s";
}


$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="../css/search_result.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <?php include 'header.php'; ?>

    <section class="search-results">
        <h2>📇 Search Results</h2>
        
<h3>
 ➡️ Available bus from <span><?= htmlspecialchars($from) ?></span>
  to <span><?= htmlspecialchars($to) ?></span>
  on <span><?= htmlspecialchars($date) ?></span>
</h3>

        <form method="GET" class="filter-form">
            <label>From:
                <input type="text" name="from" value="<?= htmlspecialchars($from) ?>" required>
            </label>
            <label>To:
                <input type="text" name="to" value="<?= htmlspecialchars($to) ?>" required>
            </label>
            <label>Date:
                <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
            </label>
            <label>Bus Type:
                <select id="bus-type" name="bus_type">
                    <option value="">All Types</option>
                    <option value="AC Bus" <?= $bus_type == "AC Bus" ? 'selected' : '' ?>>AC Bus</option>
                    <option value="Sleeper Bus" <?= $bus_type == "Sleeper Bus" ? 'selected' : '' ?>>Sleeper Bus</option>
                    <option value="Ordinary Bus" <?= $bus_type == "Ordinary Bus" ? 'selected' : '' ?>>Ordinary Bus</option>
                    <option value="Luxury Bus" <?= $bus_type == "Luxury Bus" ? 'selected' : '' ?>>Luxury Bus</option>
                    <option value="Volvo Bus" <?= $bus_type == "Volvo Bus" ? 'selected' : '' ?>>Volvo Bus</option>
                </select>


            </label>
            <button type="submit">🔍 Search</button>
            <button type="button" class="no-busbtn">🚌 Search More Bus</button>
        </form>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Bus Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Kilometers</th>
                    <th>Seats Available</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['bus_name']) ?></td>
                        <td><?= htmlspecialchars($row['from_district']) ?></td>
                        <td><?= htmlspecialchars($row['to_district']) ?></td>
                        <td><?= htmlspecialchars(date("d-m-Y", strtotime($date))) ?></td>
                        <td><?= htmlspecialchars($row['bus_type']) ?></td>
                        <td><?= htmlspecialchars(date('h:i A', strtotime($row['departure_time']))) ?></td>
                        <td><?= htmlspecialchars(date('h:i A', strtotime($row['arrival_time']))) ?></td>
                        <td><?= htmlspecialchars($row['kilometers']) ?> km</td>
                        <td><?= htmlspecialchars($row['seats_available']) ?></td>
                        <td>₹<?= htmlspecialchars($row['price']) ?></td>
                        <td>
                            <?php if (isset($_SESSION['user'])): ?>
                                <a href="book_bus.php?bus_id=<?= $row['id'] ?>&date=<?= urlencode($date) ?>" class="book-btn">Book
                                    Now</a>
                            <?php else: ?>
                                <?php $_SESSION['redirect_after_login'] = "book_bus.php?bus_id=" . $row['id'] . "&date=" . urlencode($date); ?>
                                <a href="login.php" class="book-btn" onclick="alert('Please login before booking!')">Book Now</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="no-data">😓 Oops! No buses found for your search.</p>
        <?php endif; ?>
    </section>

    <script>
        document.querySelector('.no-busbtn').addEventListener('click', function () {
            window.location.href = 'index.php';
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>

<?php
$stmt->close();
$conn->close();
?>