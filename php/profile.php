<?php
session_start();
if (!isset($_SESSION['user'])) {
  header('Location: login.php');
  exit;
}

include '../php/db.php';

$email = $_SESSION['user']['email'];

$stmt = $conn->prepare("SELECT firstname, lastname, email, phone FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if (!$user = $result->fetch_assoc()) {
  echo "User not found.";
  exit;
}

$stmt->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Your Profile - Gujarat Bus Booking</title>
  <link rel="stylesheet" href="../css/profile.css" />
  <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon" />
</head>

<body>

  <?php include '../php/header.php'; ?>

  <div class="profile-container" role="main" aria-label="User Profile Information">
    <div class="profile-header">
      <h2>👤 Your Profile</h2>
    </div>

    <div class="profile-row">
      <span class="profile-label">First Name : &nbsp;</span>
      <span class="profile-value"><?= htmlspecialchars($user['firstname']) ?></span>
    </div>

    <div class="profile-row">
      <span class="profile-label">Last Name : &nbsp;&nbsp;</span>
      <span class="profile-value"><?= htmlspecialchars($user['lastname']) ?></span>
    </div>

    <div class="profile-row">
      <span class="profile-label">Email : &nbsp;&nbsp;</span>
      <span class="profile-value"><?= htmlspecialchars($user['email']) ?></span>
    </div>

    <div class="profile-row">
      <span class="profile-label">Phone : &nbsp;&nbsp;</span>
      <span class="profile-value"><?= htmlspecialchars($user['phone']) ?></span>
    </div>

    <div class="btn-group">
      <a href="index.php" class="btn" role="button">Home</a>
      <a href="../php/logout.php" class="btn" role="button">Logout</a>
    </div>
  </div>

  <?php include '../php/footer.php'; ?>

</body>

</html>