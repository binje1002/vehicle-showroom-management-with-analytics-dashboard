<?php
session_start();
include "config/db.php";

/* ---------- LOGIN + ROLE CHECK ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: auth/login.php");
    exit;
}

/* ---------- VEHICLE ID CHECK ---------- */
if (!isset($_GET['vehicle_id'])) {
    header("Location: vehicles.php");
    exit;
}

$vehicle_id = (int)$_GET['vehicle_id'];

/* ---------- FETCH VEHICLE ---------- */
$sql = "SELECT * FROM vehicles WHERE vehicle_id = $vehicle_id AND quantity > 0";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    header("Location: vehicles.php");
    exit;
}

$vehicle = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Booking | binJe Wheels</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<header class="navbar">
    <div class="brand">
        <img src="assets/images/logo.png" alt="binJe Wheels">
        <span>binJe Wheels</span>
    </div>

    <nav>
        <a href="index.php"><i class="fa fa-house"></i> Home</a>
        <a href="vehicles.php"><i class="fa fa-motorcycle"></i> Vehicles</a>
        <a href="my_bookings.php"><i class="fa fa-book"></i> My Bookings</a>
        <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </nav>
</header>

<!-- ===== BOOKING PAGE ===== -->
<section class="booking-page">

    <h2>Book Your Vehicle</h2>
    <p class="subtitle">Fill in the details below to place your booking</p>

    <div class="booking-card">

        <form method="POST" action="process_booking.php">

            <!-- Hidden vehicle id -->
            <input type="hidden" name="vehicle_id" value="<?= $vehicle['vehicle_id']; ?>">

            <!-- Vehicle -->
            <div class="form-group">
                <label><i class="fa fa-motorcycle"></i> Selected Vehicle</label>
                <input type="text" value="<?= htmlspecialchars($vehicle['name']); ?>" readonly>
            </div>

            <!-- Name + Email -->
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fa fa-user"></i> Full Name</label>
                    <input type="text" name="full_name" required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <!-- Mobile + City -->
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fa fa-phone"></i> Mobile Number</label>
                    <input type="text" name="mobile" required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-location-dot"></i> City</label>
                    <input type="text" name="city" required>
                </div>
            </div>

            <!-- Date + Showroom -->
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fa fa-calendar"></i> Preferred Date</label>
                    <input type="date" name="booking_date" required>
                </div>

                <div class="form-group">
                    <label><i class="fa fa-store"></i> Showroom Location</label>
                    <select name="showroom" required>
                        <option value="Mumbai">Mumbai</option>
                        <option value="Pune">Pune</option>
                        <option value="Nashik">Nashik</option>
                        <option value="Nagpur">Nagpur</option>
                    </select>
                </div>
            </div>

            <!-- Submit -->
            <div class="form-actions">
                <button type="submit" class="btn primary">
                    <i class="fa fa-check"></i> Confirm Booking
                </button>
            </div>

        </form>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2025 binJe Wheels — Booking Module
</footer>

</body>
</html>
