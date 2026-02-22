<?php
session_start();
include "config/db.php";

/* ---------- LOGIN CHECK ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ---------- FETCH USER ---------- */
$user_sql = "SELECT full_name, email, phone, city FROM users WHERE user_id = $user_id";
$user_res = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_res);

/* ---------- FETCH BOOKINGS ---------- */
$booking_sql = "
    SELECT 
        b.booking_id,
        b.booking_date,
        b.showroom_location,
        b.status,
        v.name AS vehicle_name
    FROM bookings b
    JOIN vehicles v ON b.vehicle_id = v.vehicle_id
    WHERE b.user_id = $user_id
    ORDER BY b.created_at DESC
";
$bookings = mysqli_query($conn, $booking_sql);

/* ---------- COUNT BOOKINGS ---------- */
$count_sql = "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id";
$count_res = mysqli_query($conn, $count_sql);
$total_bookings = mysqli_fetch_assoc($count_res)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Account | binJe Wheels</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<style>
/* ===== NAVBAR SIZE TWEAK (LOCAL ONLY) ===== */
.navbar nav a {
    font-size: 16.5px;   /* increased from default */
    font-weight: 600;
}

.navbar nav a i {
    font-size: 16px;
}
</style>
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

<!-- ===== PAGE ===== -->
<section class="page">

    <!-- ===== PROFILE ===== -->
    <div class="table-card" style="margin-bottom:40px;">
        <h2>My Profile</h2>
        <p class="subtitle">Personal details and account summary</p>

        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" value="<?= htmlspecialchars($user['full_name']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Mobile</label>
                <input type="text" value="<?= htmlspecialchars($user['phone']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" value="<?= htmlspecialchars($user['city']) ?>" disabled>
            </div>
        </div>

        <div class="form-group">
            <label>Total Bookings</label>
            <input type="text" value="<?= $total_bookings ?>" disabled>
        </div>
    </div>

    <!-- ===== BOOKINGS ===== -->
    <div class="table-card">
        <h2>My Bookings</h2>
        <p class="subtitle">Your booking history</p>

        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle</th>
                    <th>Date</th>
                    <th>Showroom</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

            <?php if (mysqli_num_rows($bookings) > 0): ?>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($bookings)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['vehicle_name']) ?></td>
                        <td><?= date("d-m-Y", strtotime($row['booking_date'])) ?></td>
                        <td><?= htmlspecialchars($row['showroom_location']) ?></td>
                        <td>
                            <span class="badge pending">
                                <?= htmlspecialchars($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">
                        No bookings found
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2025 binJe Wheels — Customer Account
</footer>

</body>
</html>
