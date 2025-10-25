<!DOCTYPE html>
<html lang="en">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <?php include '../php/header.php'; ?>
    <div class="wrapper">
        <div class="text">
            NOTE: 1. User should never press either forward or Back buttons during the transaction. 📌 ટિકિટ બુક કરતા
            પહેલા એક્વાર BROWSER HISTORY ક્લિયર કરવી અને મોબાઇલ એપ્લીકેશન અપડેટ કરવી. 2. User should never refresh the
            page during the transaction. 📌 ટિકિટ બુક કરતી વખતે FORWORD કે BACK બટનનો ઉપયોગ કરવો નહિ. 3. Please ensure
            the reliable Internet Connectivity during entire transaction. 📌 ટ્ર્રાંઝેક્શન કરતી વખતે પેજને REFRESH કરવુ
            નહિ. 4. Ensure whole transaction should be completed within 15 minutes otherwise Seat might have got
            released. 📌 ટિકિટ બુકિંગ કરતી વખતે ટિકિટના ટ્રાંઝેક્શનની સંપુર્ણ પ્રક્રીયા ૧૫ મિનિટની અંદર પુર્ણ કરી લેવી
            નહિતર સીટ બુક થશે નહિ. 5. For any FAILURE Transactions during E & M Booking (Amount debited from the bank
            account but Ticket no generated), Refund will be processed within 7 to 10 working days. 📌 જો ઓનલાઇન અને
            મોબાઇલ એપ્લીકેશનથી ટિકિટ બુક કરતી વખતે ટ્રાંઝેક્શન ફેઇલ થાય (પૈસા કપાય જાય અને ટિકિટ બુક ના થાય) તો રીફંડ
            મુસાફરની બેંક દ્વારા મુસાફરના બેંક ખાતામા જમા કરવામા આવશે. " હવેથી ગુજરાત એસ.ટીની વોલ્વો સ્લીપર અને એ.સી
            સ્લીપરમાં દિવ્યાંગ કાર્ડ ધારક મુસાફરો પોતાના ઓળખકાર્ડના આધારે બુકિંગ કરી મુસાફરી કરી શકશે.
        </div>
    </div>


    <div class="container">
        <section class="hero">
            <h2>Book Bus Tickets Across Gujarat</h2>
            <p>Safe, comfortable and affordable travel experience. 1000+ buses available across all districts!</p>
            <p class="district-count">33 Districts Covered</p>
        </section>

        <section class="search-box">
            <h3><i class="fas fa-search"></i> Find Your Bus</h3>
            <form id="searchForm" action="../php/search_result.php" method="get">
                <div class="form-row">
                    <div class="form-group">
                        <label for="from"><i class="fas fa-map-marker-alt"></i> From</label>
                        <input list="districts" id="from" name="from" required placeholder="Type or select district">
                    </div>

                    <div class="form-group">
                        <label for="to"><i class="fas fa-map-marker-alt"></i> To</label>
                        <input list="districts" id="to" name="to" required placeholder="Type or select district">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar-alt"></i> Travel Date:</label>
                        <input type="date" id="date" name="date" required>
                    </div>

                    <div class="form-group">
                        <label for="bus-type"><i class="fas fa-bus"></i> Bus Type:</label>
                        <select id="bus-type" name="bus_type">
                            <option value="">All Types</option>
                            <option value="ac">AC Bus</option>
                            <option value="sleeper">Sleeper Bus</option>
                            <option value="ordinary">Ordinary Bus</option>
                            <option value="luxury">Luxury Bus</option>
                            <option value="volvo">Volvo Bus</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="search-btn"><i class="fas fa-search"></i> Search Buses</button>

                <datalist id="districts">
                    <option value="Ahmedabad">
                    <option value="Amreli">
                    <option value="Anand">
                    <option value="Aravalli">
                    <option value="Banaskantha">
                    <option value="Bharuch">
                    <option value="Bhavnagar">
                    <option value="Botad">
                    <option value="Chhota Udaipur">
                    <option value="Dahod">
                    <option value="Dang">
                    <option value="Devbhoomi Dwarka">
                    <option value="Gandhinagar">
                    <option value="Gir Somnath">
                    <option value="Jamnagar">
                    <option value="Junagadh">
                    <option value="Kheda">
                    <option value="Kutch">
                    <option value="Mahisagar">
                    <option value="Mehsana">
                    <option value="Morbi">
                    <option value="Narmada">
                    <option value="Navsari">
                    <option value="Panchmahal">
                    <option value="Patan">
                    <option value="Porbandar">
                    <option value="Rajkot">
                    <option value="Sabarkantha">
                    <option value="Surat">
                    <option value="Surendranagar">
                    <option value="Tapi">
                    <option value="Vadodara">
                    <option value="Valsad">
                </datalist>
            </form>
        </section>

        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        include 'db.php';

        $user_id = $_SESSION['user']['id'] ?? null;

        $booked_buses = [];
        if ($user_id) {
            $stmt = $conn->prepare("
        SELECT b.*, bd.bus_name, bd.departure_time, bd.arrival_time 
        FROM bookings b
        JOIN bus_data bd ON b.bus_id = bd.id
        WHERE b.user_id = ?
        ORDER BY b.travel_date DESC, b.booking_time DESC
    ");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['departure_time'] = date("h:i A", strtotime($row['departure_time']));
                $row['arrival_time'] = date("h:i A", strtotime($row['arrival_time']));
                $booked_buses[] = $row;
            }
            $stmt->close();
        }
        ?>

        <section id="searchResults">
            <?php if (!empty($booked_buses)): ?>
                <h2> 🚌 Your Booked Buses</h2>
                <table border="4" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Bus Name</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Travel Date</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Seats Booked</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($booked_buses as $bus): ?>
                            <tr>
                                <td style="padding-left: 1rem; padding-right: 1rem;"><?= htmlspecialchars($bus['bus_name']) ?>
                                </td>
                                <td style="padding-left: 1rem; padding-right: 1rem;">
                                    <?= htmlspecialchars($bus['from_district']) ?></td>
                                <td style="padding-left: 1rem; padding-right: 1rem;">
                                    <?= htmlspecialchars($bus['to_district']) ?></td>
                                <td style="padding-left: 1rem; padding-right: 1rem;">
                                    <?= date("d-m-Y", strtotime($bus['travel_date'])) ?></td>
                                <td style="padding-left: 1rem; padding-right: 1rem;">
                                    <?= htmlspecialchars($bus['departure_time']) ?></td>
                                <td style="padding-left: 1rem; padding-right: 1rem;">
                                    <?= htmlspecialchars($bus['arrival_time']) ?></td>
                                <td style="padding-left: 2.7rem;"><?= (int) $bus['seats_booked'] ?></td>
                                <td>
                                    <a href="confirm_booking.php?bus_id=<?= $bus['bus_id'] ?>&date=<?= urlencode($bus['travel_date']) ?>"
                                        style="padding-left: 1rem; padding-right: 1rem;">View details</a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="results-placeholder">
                    <div class="bus-icon02">🚌</div>
                    <p>Your booked buses will appear here.</p>
                </div>
            <?php endif; ?>
        </section>

        <?php
        $conn->close();
        ?>


        <div class="features-section">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Safe & Secure Booking</h3>
                <p>Your transactions are protected with 256-bit SSL encryption. We ensure your personal and payment
                    details are completely secure.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h3>Best Price Guarantee</h3>
                <p>We guarantee the lowest prices for all bus routes. Found a lower price? We'll match it and give you
                    10% extra discount.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Customer Support</h3>
                <p>Our dedicated support team is available round the clock to assist you with bookings, cancellations,
                    or any travel queries.</p>
            </div>
        </div>

        <section class="districts-section">
            <h3><i class="fas fa-map-marked-alt"></i> All 33 Districts of Gujarat</h3>
            <div class="districts-grid">
                <div class="district-item">Ahmedabad</div>
                <div class="district-item">Amreli</div>
                <div class="district-item">Anand</div>
                <div class="district-item">Aravalli</div>
                <div class="district-item">Banaskantha</div>
                <div class="district-item">Bharuch</div>
                <div class="district-item">Bhavnagar</div>
                <div class="district-item">Botad</div>
                <div class="district-item">Chhota Udaipur</div>
                <div class="district-item">Dahod</div>
                <div class="district-item">Dang</div>
                <div class="district-item">Devbhoomi Dwarka</div>
                <div class="district-item">Gandhinagar</div>
                <div class="district-item">Gir Somnath</div>
                <div class="district-item">Jamnagar</div>
                <div class="district-item">Junagadh</div>
                <div class="district-item">Kheda</div>
                <div class="district-item">Kutch</div>
                <div class="district-item">Mahisagar</div>
                <div class="district-item">Mehsana</div>
                <div class="district-item">Morbi</div>
                <div class="district-item">Narmada</div>
                <div class="district-item">Navsari</div>
                <div class="district-item">Panchmahal</div>
                <div class="district-item">Patan</div>
                <div class="district-item">Porbandar</div>
                <div class="district-item">Rajkot</div>
                <div class="district-item">Sabarkantha</div>
                <div class="district-item">Surat</div>
                <div class="district-item">Surendranagar</div>
                <div class="district-item">Tapi</div>
                <div class="district-item">Vadodara</div>
                <div class="district-item">Valsad</div>
            </div>
        </section>

        <div class="features-section">
            <div class="feature-card"
                style="background: url(../photo/bus1.jpg); background-size: cover; background-repeat: no-repeat;">

            </div>

            <div class="feature-card"
                style="background: url(../photo/bus2.jpg); background-size: cover; background-repeat: no-repeat;">

            </div>

            <div class="feature-card"
                style="background: url(../photo/bus3.jpg); background-size: cover; background-repeat: no-repeat;">
                <div class="feature-icon">
                    <!-- <i class="fas fa-headset"></i> -->
                </div>
                <h3>-</h3>
                <p>.<br>.<br>.</p>
            </div>
        </div>

        <section class="popular-routes">
            <h3><i class="fas fa-star"></i> Popular Gujarat Routes</h3>
            <div class="routes-grid">

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Surat → Rajkot</h4>
                    <p><span>Distance:</span> 320 km</p>
                    <p><span>Fare:</span> ₹500 - ₹900</p>
                    <p><span>Time:</span> 6-7 hours</p>
                    <!-- <p class="bus-count">8 buses available</p> -->
                </div>

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Bhavnagar → Jamnagar</h4>
                    <p><span>Distance:</span> 180 km</p>
                    <p><span>Fare:</span> ₹300 - ₹550</p>
                    <p><span>Time:</span> 4-5 hours</p>
                    <!-- <p class="bus-count">6 buses available</p> -->
                </div>

                <!-- <div class="route-card">
                    <h4><i class="fas fa-route"></i> Gandhinagar → Ahmedabad</h4>
                    <p><span>Distance:</span> 30 km</p>
                    <p><span>Fare:</span> ₹50 - ₹100</p>
                    <p><span>Time:</span> 45-60 min</p>
                    <p class="bus-count">20 buses available</p>
                </div> -->

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Kutch → Ahmedabad</h4>
                    <p><span>Distance:</span> 400 km</p>
                    <p><span>Fare:</span> ₹600 - ₹1100</p>
                    <p><span>Time:</span> 8-9 hours</p>
                    <!-- <p class="bus-count">7 buses available</p> -->
                </div>

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Valsad → Surat</h4>
                    <p><span>Distance:</span> 90 km</p>
                    <p><span>Fare:</span> ₹150 - ₹300</p>
                    <p><span>Time:</span> 2 hours</p>
                    <!-- <p class="bus-count">15 buses available</p> -->
                </div>

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Junagadh → Somnath</h4>
                    <p><span>Distance:</span> 85 km</p>
                    <p><span>Fare:</span> ₹120 - ₹250</p>
                    <p><span>Time:</span> 1.5 hours</p>
                    <!-- <p class="bus-count">10 buses available</p> -->
                </div>

                <div class="route-card">
                    <h4><i class="fas fa-route"></i> Mehsana → Patan</h4>
                    <p><span>Distance:</span> 65 km</p>
                    <p><span>Fare:</span> ₹100 - ₹180</p>
                    <p><span>Time:</span> 1.25 hours</p>
                    <!-- <p class="bus-count">9 buses available</p> -->
                </div>
            </div>
        </section>
    </div>

    <script src="../javascript/home.js"></script>
    <?php include '../php/footer.php'; ?>
</body>

</html>