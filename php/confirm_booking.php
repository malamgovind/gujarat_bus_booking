<?php
session_start();
include 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$allowed_payment_methods = ['cash', 'card', 'online', 'unknown'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bus_id'])) {
    $bus_id = intval($_POST['bus_id'] ?? 0);
    $seats = intval($_POST['seats'] ?? 0);
    $payment_method = strtolower(trim($_POST['payment_method'] ?? 'unknown'));
    $travel_date = $_POST['travel_date'] ?? '';

    if (!$bus_id || $seats <= 0 || !$travel_date) {
        echo "Invalid booking data.";
        exit;
    }

    if (!in_array($payment_method, $allowed_payment_methods, true)) {
        $payment_method = 'unknown';
    }

    $date_obj = DateTime::createFromFormat('Y-m-d', $travel_date);
    if (!$date_obj || $date_obj->format('Y-m-d') !== $travel_date) {
        echo "Invalid travel date format.";
        exit;
    }

    $conn->begin_transaction();

    $stmt = $conn->prepare("SELECT * FROM bus_data WHERE id = ?");
    $stmt->bind_param("i", $bus_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bus = $result->fetch_assoc();
    $stmt->close();

    if (!$bus) {
        $conn->rollback();
        echo "Bus not found.";
        exit;
    }

    if ($bus['seats_available'] < $seats) {
        $conn->rollback();
        echo "Not enough seats available.";
        exit;
    }

    $from = $bus['from_district'];
    $to = $bus['to_district'];
    $price = $bus['price'];
    $kilometers = $bus['kilometers'];
    $total_price = $seats * $price;

    $insert = $conn->prepare("INSERT INTO bookings (user_id, bus_id, from_district, to_district, travel_date, kilometers, seats_booked, total_price, payment_method, booking_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $insert->bind_param("iisssiids", $user_id, $bus_id, $from, $to, $travel_date, $kilometers, $seats, $total_price, $payment_method);

    if (!$insert->execute()) {
        $conn->rollback();
        echo "Booking insert failed: " . htmlspecialchars($insert->error);
        exit;
    }
    $insert->close();

    $update = $conn->prepare("UPDATE bus_data SET seats_available = seats_available - ? WHERE id = ?");
    $update->bind_param("ii", $seats, $bus_id);

    if (!$update->execute()) {
        $conn->rollback();
        echo "Seat update failed: " . htmlspecialchars($update->error);
        exit;
    }
    $update->close();

    $conn->commit();
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>Gujarat Bus Booking</title>
        <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: #f0f8ff;
            }

            .confirmation-box {
                max-width: 600px;
                margin: 50px auto;
                padding: 30px;
                background: white;
                border-left: 8px solid #28a745;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            h2 {
                color: #28a745;
            }

            .label {
                font-weight: bold;
            }

            .no-print {
                margin-top: 20px;
            }

            .no-print a {
                text-decoration: none;
                background: #007bff;
                color: white;
                padding: 10px 20px;
                border-radius: 5px;
                margin-right: 10px;
            }

            .download-btn {
                background: #28a745 !important;
            }
        </style>
    </head>

    <body>
        <div class="confirmation-box" id="ticket">
            <h2>✅ Booking Confirmed Successfully!</h2>
            <p><span class="label">Bus:</span> <?= htmlspecialchars($bus['bus_name']) ?></p>
            <p><span class="label">From:</span> <?= htmlspecialchars($from) ?></p>
            <p><span class="label">To:</span> <?= htmlspecialchars($to) ?></p>
            <p><span class="label">Travel Date:</span> <?= $date_obj->format('d-m-Y') ?></p>
            <p><span class="label">Departure Time:</span> <?= date('h:i A', strtotime($bus['departure_time'])) ?></p>
            <p><span class="label">Arrival Time:</span> <?= date('h:i A', strtotime($bus['arrival_time'])) ?></p>
            <p><span class="label">Kilometers:</span> <?= (int) $kilometers ?> km</p>
            <p><span class="label">Seats Booked:</span> <?= (int) $seats ?></p>
            <p><span class="label">Total Price:</span> ₹<?= number_format($total_price, 2) ?></p>
            <div class="no-print">
                <a href="index.php">Go to Home</a>
                <a href="#" class="download-btn" onclick="downloadPDF()">Download Ticket</a>
            </div>
        </div>

        <script>
            function downloadPDF() {
                const buttons = document.querySelectorAll('.no-print');
                buttons.forEach(el => el.style.display = 'none');
                const element = document.getElementById('ticket');
                const opt = {
                    margin: 0.5,
                    filename: 'bus_ticket.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
                };
                html2pdf().from(element).set(opt).save().then(() => {
                    buttons.forEach(el => el.style.display = 'block');
                });
            }
        </script>
    </body>

    </html>
    <?php
    exit;
}

// === HANDLE BOOKING CANCELLATION ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['cancel_booking']);

    // Get booking info
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();

    if ($booking) {
        // Restore seats
        $stmt = $conn->prepare("UPDATE bus_data SET seats_available = seats_available + ? WHERE id = ?");
        $stmt->bind_param("ii", $booking['seats_booked'], $booking['bus_id']);
        $stmt->execute();
        $stmt->close();

        // Delete booking
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $stmt->close();

        echo "Booking cancelled successfully. <a href='index.php'>Go Home</a>";
        exit;
    } else {
        echo "Booking not found.";
        exit;
    }
}

// === VIEW BOOKING DETAILS ===
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $bus_id = intval($_GET['bus_id'] ?? 0);
    $travel_date = $_GET['date'] ?? '';

    if (!$bus_id || !$travel_date) {
        echo "Invalid parameters.";
        exit;
    }

    $stmt = $conn->prepare("
        SELECT b.*, bus.bus_name, bus.departure_time, bus.arrival_time 
        FROM bookings b 
        JOIN bus_data bus ON b.bus_id = bus.id 
        WHERE b.user_id = ? AND b.bus_id = ? AND b.travel_date = ?
        LIMIT 1
    ");
    $stmt->bind_param("iis", $user_id, $bus_id, $travel_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();

    if (!$booking) {
        echo "Booking not found.";
        exit;
    }

    $date_obj = DateTime::createFromFormat('Y-m-d', $booking['travel_date']);
    ?>
    <!DOCTYPE html>
    <html>

    <head>
        <title>View Booking</title>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f8f8f8;
                padding: 30px;
            }

            .ticket-box {
                max-width: 600px;
                background: white;
                margin: auto;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            .ticket-box h2 {
                margin-bottom: 20px;
                color: #28a745;
            }

            .info {
                margin-bottom: 12px;
            }

            .info label {
                font-weight: bold;
                display: inline-block;
                width: 150px;
            }

            .no-print {
                margin-top: 20px;
            }

            .no-print a,
            .no-print form {
                display: inline-block;
            }

            .no-print a,
            .no-print button {
                background: #007bff;
                color: white;
                padding: 10px 15px;
                text-decoration: none;
                border-radius: 5px;
                margin-right: 10px;
                border: none;
                cursor: pointer;
            }

            .download-btn {
                background: #28a745 !important;
            }

            .cancel-btn {
                background: #dc3545 !important;
            }
        </style>
    </head>

    <body>

        <div class="ticket-box" id="ticket">
            <h2>🎫 Booking Details</h2>
            <div class="info"><label>Bus:</label> <?= htmlspecialchars($booking['bus_name']) ?></div>
            <div class="info"><label>From:</label> <?= htmlspecialchars($booking['from_district']) ?></div>
            <div class="info"><label>To:</label> <?= htmlspecialchars($booking['to_district']) ?></div>
            <div class="info"><label>Travel Date:</label> <?= $date_obj->format('d-m-Y') ?></div>
            <div class="info"><label>Departure Time:</label> <?= date('h:i A', strtotime($booking['departure_time'])) ?>
            </div>
            <div class="info"><label>Arrival Time:</label> <?= date('h:i A', strtotime($booking['arrival_time'])) ?></div>
            <div class="info"><label>Kilometers:</label> <?= (int) $booking['kilometers'] ?> km</div>
            <div class="info"><label>Seats Booked:</label> <?= (int) $booking['seats_booked'] ?></div>
            <div class="info"><label>Total Price:</label> ₹<?= number_format($booking['total_price'], 2) ?></div>
            <div class="info"><label>Payment Method:</label> <?= htmlspecialchars($booking['payment_method']) ?></div>

            <div class="no-print">
                <a href="../php/index.php">Go to Home</a>
                <a href="#" class="download-btn" onclick="downloadPDF()">Download Ticket</a>
                <form method="post" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    <input type="hidden" name="cancel_booking" value="<?= $booking['id'] ?>">
                    <button type="submit" class="cancel-btn">Cancel Booking</button>
                </form>
            </div>
        </div>

        <script>
            function downloadPDF() {
                const buttons = document.querySelectorAll('.no-print');
                buttons.forEach(el => el.style.display = 'none');
                const element = document.getElementById('ticket');
                const opt = {
                    margin: 0.5,
                    filename: 'bus_ticket.pdf',
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
                };
                html2pdf().from(element).set(opt).save().then(() => {
                    buttons.forEach(el => el.style.display = 'block');
                });
            }
        </script>
    </body>

    </html>
    <?php
    exit;
}

echo "Invalid request method.";
exit;
?>