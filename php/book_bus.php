<?php
session_start();
include 'db.php';

if (!isset($_GET['bus_id']) || !isset($_GET['date'])) {
    echo "Bus ID or travel date missing.";
    exit;
}

$bus_id = intval($_GET['bus_id']);
$date = $_GET['date'];

if (!DateTime::createFromFormat('Y-m-d', $date)) {
    echo "Invalid date format.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bus_data WHERE id = ?");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Bus not found.";
    exit;
}

$bus = $result->fetch_assoc();

$departure_time_ampm = date("h:i A", strtotime($bus['departure_time']));
$arrival_time_ampm = date("h:i A", strtotime($bus['arrival_time']));
?>

<!DOCTYPE html>
<html>

<head>
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/book_bus.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>
<?php include 'header.php'; ?>

<body>
    <section class="book-bus">
        <h2>
            <span class="label">🚌 Book Bus:</span>
            <span class="bus-name"><?= htmlspecialchars($bus['bus_name']) ?></span>
        </h2>
        <div class="container">
            <div class="one">
                <form action="confirm_booking.php" method="POST">
                    <input type="hidden" name="bus_id" value="<?= htmlspecialchars($bus['id']) ?>">
                    <input type="hidden" name="travel_date" value="<?= htmlspecialchars($date) ?>">
                    <input type="hidden" name="departure_time" value="<?= htmlspecialchars($departure_time_ampm) ?>">
                    <input type="hidden" name="arrival_time" value="<?= htmlspecialchars($arrival_time_ampm) ?>">

                    <table border="5" cellpadding="10" cellspacing="0">
                        <tr>
                            <th>From</th>
                            <td><?= htmlspecialchars($bus['from_district']) ?></td>
                        </tr>
                        <tr>
                            <th>To</th>
                            <td><?= htmlspecialchars($bus['to_district']) ?></td>
                        </tr>
                        <tr>
                            <th>Travel Date</th>
                            <td><?= date('d-m-Y', strtotime($date)) ?></td>
                        </tr>
                        <tr>
                            <th>Departure Time</th>
                            <td><?= htmlspecialchars($departure_time_ampm) ?></td>
                        </tr>
                        <tr>
                            <th>Arrival Time</th>
                            <td><?= htmlspecialchars($arrival_time_ampm) ?></td>
                        </tr>
                        <tr>
                            <th>Price per seat</th>
                            <td>₹<?= htmlspecialchars($bus['price']) ?></td>
                        </tr>
                        <tr>
                            <th><label for="payment_method">Payment Method</label></th>
                            <td>
                                <select name="payment_method" id="payment_method" required>
                                    <option value="">payment_method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Card">Card</option>
                                    <option value="UPI">UPI</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="seats">Number of seats</label></th>
                            <td>
                                <input type="number" name="seats" id="seats" min="1"
                                    max="<?= $bus['seats_available'] ?>" value="1" required>
                            </td>
                        </tr>
                    </table>
            </div>

            <div class="two">
                <p style="font-size: 1.5rem; font-weight: 600;">
                    Total Amount: ₹<span id="total_amount"
                        style="color: red; font-weight: 700;"><?= $bus['price'] ?></span>
                </p>
                <input type="hidden" name="amount" id="amount" value="<?= $bus['price'] ?>">

                <button type="submit" id="submitbooking">Confirm Booking</button>
            </div>
            </form>
        </div>
    </section>

    <script>
        const seatsInput = document.getElementById('seats');
        const pricePerSeat = <?= $bus['price'] ?>;
        const amountInput = document.getElementById('amount');
        const totalAmountSpan = document.getElementById('total_amount');

        seatsInput.addEventListener('input', () => {
            let seats = parseInt(seatsInput.value) || 1;
            if (seats < 1) seats = 1;
            if (seats > <?= $bus['seats_available'] ?>) seats = <?= $bus['seats_available'] ?>;
            seatsInput.value = seats;
            const total = (seats * pricePerSeat).toFixed(2);
            amountInput.value = total;
            totalAmountSpan.textContent = total;
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>