<?php
session_start();
include "config/db.php";

/* ---------- Validate vehicle_id ---------- */
if (!isset($_GET['vehicle_id'])) {
    header("Location: vehicles.php");
    exit;
}

$vehicle_id = intval($_GET['vehicle_id']);

/* ---------- Fetch vehicle ---------- */
$sql = "SELECT * FROM vehicles WHERE vehicle_id = $vehicle_id LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    header("Location: vehicles.php");
    exit;
}

$vehicle = mysqli_fetch_assoc($result);

/* ---------- Safe values ---------- */
$description  = !empty($vehicle['description'])
    ? $vehicle['description']
    : "Detailed specifications and features of this vehicle.";

$transmission = !empty($vehicle['transmission'])
    ? $vehicle['transmission']
    : "Manual";

$inStock = ($vehicle['quantity'] > 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($vehicle['name']); ?> | binJe Wheels</title>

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
        <?php if (!isset($_SESSION['role'])): ?>
            <a href="index.php">Home</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="auth/login.php">Login</a>
        <?php elseif ($_SESSION['role'] === 'customer'): ?>
            <a href="index.php">Home</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<!-- ===== VEHICLE DETAILS ===== -->
<section class="page">

    <div class="page-header center">
        <h2>Vehicle Details</h2>
        <p class="subtitle">Complete specifications and information</p>
    </div>

    <div class="table-card">

        <div style="display:grid; grid-template-columns:1fr 1.2fr; gap:40px; align-items:center;">

            <!-- IMAGE -->
            <div style="text-align:center;">
                <img src="assets/images/<?= htmlspecialchars($vehicle['image']); ?>"
                     alt="<?= htmlspecialchars($vehicle['name']); ?>"
                     style="max-width:100%; border-radius:16px;
                     box-shadow:0 15px 35px rgba(0,0,0,0.15);">
            </div>

            <!-- DETAILS -->
            <div>
                <h3 style="font-size:28px; margin-bottom:10px;">
                    <?= htmlspecialchars($vehicle['name']); ?>
                </h3>

                <p style="color:#6b7280; margin-bottom:20px;">
                    <?= htmlspecialchars($description); ?>
                </p>

                <table class="data-table">
                    <tr>
                        <th>Engine Capacity</th>
                        <td><?= htmlspecialchars($vehicle['engine_cc']); ?></td>
                    </tr>
                    <tr>
                        <th>Type</th>
                        <td><?= ucfirst(htmlspecialchars($vehicle['type'])); ?></td>
                    </tr>
                    <tr>
                        <th>Mileage</th>
                        <td><?= htmlspecialchars($vehicle['mileage']); ?></td>
                    </tr>
                    <tr>
                        <th>Transmission</th>
                        <td><?= htmlspecialchars($transmission); ?></td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td><strong>₹ <?= number_format($vehicle['price']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php if ($inStock): ?>
                                <span class="status active">Available</span>
                            <?php else: ?>
                                <span class="status inactive">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <!-- ACTIONS -->
                <div style="margin-top:25px;">
                    <?php if ($inStock): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                            <a href="booking.php?vehicle_id=<?= $vehicle['vehicle_id']; ?>"
                               class="btn primary">
                                <i class="fa fa-calendar-check"></i> Book This Vehicle
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn primary">
                                <i class="fa fa-right-to-bracket"></i> Login to Book
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn secondary" disabled>Out of Stock</button>
                    <?php endif; ?>

                    <a href="vehicles.php" class="btn secondary" style="margin-left:10px;">
                        <i class="fa fa-arrow-left"></i> Back to Vehicles
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
    © 2025 binJe Wheels — Vehicle Details
</footer>

</body>
</html>
