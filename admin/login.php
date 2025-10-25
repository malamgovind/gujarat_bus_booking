<?php
session_start();
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
  header("Location: dashboard.php");
  exit();
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Admin Panel</title>
  <link rel="stylesheet" href="../admin/css/login.css">
  <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
  <div class="box">
    <h2>Admin Login</h2>
    <?php if ($error == 'invalid'): ?>
      <p class="error">Invalid Username or Password</p>
    <?php endif; ?>
    <form action="login_check.php" method="post">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>

</html>