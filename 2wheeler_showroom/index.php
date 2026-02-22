<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>binJe Wheels</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ===== NAVBAR (COMMON) ===== -->
<?php include "navbar.php"; ?>

<!-- ===== HERO SECTION ===== -->
<section class="hero">
    <h1>
        Experience the Future of Two-Wheelers at
        <span>binJe Wheels</span>
    </h1>

    <p>
        Discover premium bikes & scooters, book seamlessly, and enjoy a smarter showroom experience.
    </p>

    <div class="actions">
        <?php if (!isset($_SESSION['role'])): ?>
            <a href="auth/login.php" class="btn primary">Get Started</a>
        <?php endif; ?>
        <a href="vehicles.php" class="btn secondary">Explore Vehicles</a>
    </div>
</section>

<!-- ===== FEATURE CARDS ===== -->
<section class="cards">

    <div class="card">
        <i class="fa fa-layer-group"></i>
        <h3>Premium Showroom Experience</h3>
        <p>
            A modern digital platform to explore and manage two-wheelers effortlessly.
        </p>
    </div>

    <div class="card">
        <i class="fa fa-calendar-check"></i>
        <h3>Easy Online Booking</h3>
        <p>
            Book your preferred vehicle in minutes with a smooth, hassle-free process.
        </p>
    </div>

    <div class="card">
        <i class="fa fa-chart-line"></i>
        <h3>Smart Insights</h3>
        <p>
            Data-driven insights to enhance customer experience and business decisions.
        </p>
    </div>

</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2025 binJe Wheels — Premium Two-Wheeler Showroom Experience
</footer>

</body>
</html>
