<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bus_name = $_POST['bus_name'];
    $from = $_POST['from_district'];
    $to = $_POST['to_district'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $bus_type = $_POST['bus_type'];
    $kilometers = $_POST['kilometers'];
    $price = $_POST['price'];
    $seats_available = $_POST['seats_available'];

    $sql = "INSERT INTO bus_data (bus_name, from_district, to_district, departure_time, arrival_time, bus_type, kilometers, price, seats_available)
            VALUES ('$bus_name', '$from', '$to', '$departure_time', '$arrival_time', '$bus_type', '$kilometers', '$price', '$seats_available')";

    if ($conn->query($sql)) {
        header("Location: manage_buses.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/add_bus.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>➕ Add New Bus</h2>
        <form method="POST">
            <label for="bus_name">Bus Name:</label>
            <input type="text" name="bus_name" id="bus_name" required>

            <label for="from_district">From:</label>
            <select name="from_district" id="from_district" required>
                <option value="">Select District</option>
                <option value="Ahmedabad">Ahmedabad</option>
                <option value="Amreli">Amreli</option>
                <option value="Anand">Anand</option>
                <option value="Aravalli">Aravalli</option>
                <option value="Banaskantha">Banaskantha</option>
                <option value="Bharuch">Bharuch</option>
                <option value="Bhavnagar">Bhavnagar</option>
                <option value="Botad">Botad</option>
                <option value="Chhota Udaipur">Chhota Udaipur</option>
                <option value="Dahod">Dahod</option>
                <option value="Dang">Dang</option>
                <option value="Devbhoomi Dwarka">Devbhoomi Dwarka</option>
                <option value="Gandhinagar">Gandhinagar</option>
                <option value="Gir Somnath">Gir Somnath</option>
                <option value="Jamnagar">Jamnagar</option>
                <option value="Junagadh">Junagadh</option>
                <option value="Kheda">Kheda</option>
                <option value="Kutch">Kutch</option>
                <option value="Mahisagar">Mahisagar</option>
                <option value="Mehsana">Mehsana</option>
                <option value="Morbi">Morbi</option>
                <option value="Narmada">Narmada</option>
                <option value="Navsari">Navsari</option>
                <option value="Panchmahal">Panchmahal</option>
                <option value="Patan">Patan</option>
                <option value="Porbandar">Porbandar</option>
                <option value="Rajkot">Rajkot</option>
                <option value="Sabarkantha">Sabarkantha</option>
                <option value="Surat">Surat</option>
                <option value="Surendranagar">Surendranagar</option>
                <option value="Tapi">Tapi</option>
                <option value="Vadodara">Vadodara</option>
                <option value="Valsad">Valsad</option>
            </select>

            <label for="to_district">To:</label>
            <select name="to_district" id="to_district" required>
                <option value="">Select District</option>
                <option value="Ahmedabad">Ahmedabad</option>
                <option value="Amreli">Amreli</option>
                <option value="Anand">Anand</option>
                <option value="Aravalli">Aravalli</option>
                <option value="Banaskantha">Banaskantha</option>
                <option value="Bharuch">Bharuch</option>
                <option value="Bhavnagar">Bhavnagar</option>
                <option value="Botad">Botad</option>
                <option value="Chhota Udaipur">Chhota Udaipur</option>
                <option value="Dahod">Dahod</option>
                <option value="Dang">Dang</option>
                <option value="Devbhoomi Dwarka">Devbhoomi Dwarka</option>
                <option value="Gandhinagar">Gandhinagar</option>
                <option value="Gir Somnath">Gir Somnath</option>
                <option value="Jamnagar">Jamnagar</option>
                <option value="Junagadh">Junagadh</option>
                <option value="Kheda">Kheda</option>
                <option value="Kutch">Kutch</option>
                <option value="Mahisagar">Mahisagar</option>
                <option value="Mehsana">Mehsana</option>
                <option value="Morbi">Morbi</option>
                <option value="Narmada">Narmada</option>
                <option value="Navsari">Navsari</option>
                <option value="Panchmahal">Panchmahal</option>
                <option value="Patan">Patan</option>
                <option value="Porbandar">Porbandar</option>
                <option value="Rajkot">Rajkot</option>
                <option value="Sabarkantha">Sabarkantha</option>
                <option value="Surat">Surat</option>
                <option value="Surendranagar">Surendranagar</option>
                <option value="Tapi">Tapi</option>
                <option value="Vadodara">Vadodara</option>
                <option value="Valsad">Valsad</option>
            </select>

            <label for="departure_time">Departure Time:</label>
            <input type="time" name="departure_time" id="departure_time" required>

            <label for="arrival_time">Arrival Time:</label>
            <input type="time" name="arrival_time" id="arrival_time" required>

            <label for="bus-type">Type:</label>
            <select id="bus-type" name="bus_type" required>
                <option value="">-- Select Bus Type --</option>
                <option value="ac">AC Bus</option>
                <option value="sleeper">Sleeper Bus</option>
                <option value="ordinary">Ordinary Bus</option>
                <option value="luxury">Luxury Bus</option>
                <option value="volvo">Volvo Bus</option>
            </select>

            <label for="kilometers">Kilometers:</label>
            <input type="number" name="kilometers" id="kilometers" required>

            <label for="price">Price:</label>
            <input type="number" name="price" id="price" required>

            <label for="seats_available">Seats:</label>
            <input type="number" name="seats_available" id="seats_available" required>

            <input type="submit" value="Add Bus">
        </form>
        <a class="a" href="manage_buses.php">← Back</a>
    </div>
</body>

</html>