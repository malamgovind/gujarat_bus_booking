<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="../photo/GSRTC-LOGO.png" type="image/x-icon">
</head>

<body>
    <header>
        <div class="logo">
            <div class="bus-icon">
                <img src="../photo/GSRTC-logo.png" alt="buslogo">
            </div>
            <h1>Gujarat Bus Booking</h1>
        </div>

        <!-- ✅ Toggle (hamburger) button -->
        <button class="menu-toggle" id="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>

        <nav id="nav-menu">
            <a href="../php/index.php" class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Home
            </a>

            <a href="../php/buses.php" class="<?= ($currentPage == 'buses.php') ? 'active' : '' ?>">
                <i class="fas fa-bus"></i> Buses
            </a>

            <?php if (isset($_SESSION['user'])): ?>
                <a href="../php/profile.php" class="<?= ($currentPage == 'profile.php') ? 'active' : '' ?>">
                    <i class="fas fa-user"></i> Profile
                </a>
            <?php else: ?>
                <a href="../php/login.php"
                    class="<?= ($currentPage == 'login.php' || $currentPage == 'register.php') ? 'active' : '' ?>">
                    <i class="fas fa-user"></i> Login
                </a>
            <?php endif; ?>

            <a href="../php/about.php" class="<?= ($currentPage == 'about.php') ? 'active' : '' ?>">
                <i class="fa-solid fa-circle-info"></i> About
            </a>
        </nav>
    </header>

    <!-- ✅ Responsive Toggle Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.getElementById('menu-toggle');
            const navMenu = document.getElementById('nav-menu');

            function toggleMenu(e) {
                e.preventDefault();
                navMenu.classList.toggle('active');
                toggleBtn.classList.toggle('active');

                // change icon between bars and X
                const icon = toggleBtn.querySelector('i');
                if (icon.classList.contains('fa-bars')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }

            toggleBtn.addEventListener('click', toggleMenu);
            toggleBtn.addEventListener('touchstart', toggleMenu);
        });
    </script>
</body>
</html>
