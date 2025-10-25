<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="../css/register.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>

    <div class="auth-box">
        <div class="auth-header">
            <h2>Create New Account</h2>
            <p>Please fill in your details</p>
        </div>

        <form id="registerForm" action="../php/register_check.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="firstname">First Name:</label>
                    <input type="text" id="firstname" required placeholder="Your first name">
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name:</label>
                    <input type="text" id="lastname" required placeholder="Your last name">
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <div style="display: flex; gap: 10px;">
                    <input type="tel" id="phone" required placeholder="Your mobile number" style="flex: 1;">
                    <button type="button" id="sendOtpBtn">Send OTP</button>
                </div>
                <div id="otp-timer" style="color: green; margin-top: 8px;"></div>
            </div>

            <div class="form-group" id="otpSection" style="display: none;">
                <label for="otp">Enter OTP:</label>
                <input type="text" id="otp" placeholder="Enter OTP">
            </div>

            <div class="form-group">
                <label for="reg-email">Email:</label>
                <input type="email" id="reg-email" required placeholder="Your email address">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="reg-password">Password:</label>
                    <input type="password" id="reg-password" required placeholder="Create password">
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm Password:</label>
                    <input type="password" id="confirm-password" required placeholder="Re-enter password">
                </div>
            </div>

            <div class="form-agreement">
                <label>
                    <input type="checkbox" required>
                    I agree to the <a href="#">Terms & Conditions</a>
                </label>
            </div>

            <button type="submit">Register</button>

            <div class="form-footer">
                <p>Already have an account? <a href="login.php">Login</a></p>
            </div>
        </form>
    </div>

    <?php include 'footer.php'; ?>
    <script src="../javascript/register.js"></script>
</body>

</html>