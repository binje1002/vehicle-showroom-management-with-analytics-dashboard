<?php
session_start();
include "../config/db.php";

/* ---------- ADMIN SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ---------- FETCH VEHICLES ---------- */
$query = "SELECT * FROM vehicles ORDER BY vehicle_id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Vehicles | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<!-- PAGE -->
<section class="vehicles-page">

    <!-- HEADER ROW -->
    <div class="vehicles-header">
        <div>
            <h2>Manage Vehicles</h2>
            <p class="subtitle">
                Add, update, or remove vehicles available in the showroom.
            </p>
        </div>

        <a href="add_vehicle.php" class="btn primary">
            <i class="fa fa-plus"></i> Add New Vehicle
        </a>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">

        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle Name</th>
                    <th>Type</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)) {

                $status = ($row['quantity'] > 0) ? 'Available' : 'Out of Stock';
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= ucfirst($row['type']); ?></td>
                    <td><?= number_format($row['price']); ?></td>
                    <td><?= $row['quantity']; ?></td>
                    <td>
                        <?php if ($row['quantity'] > 0): ?>
                            <span class="status active">Available</span>
                        <?php else: ?>
                            <span class="status inactive">Out of Stock</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <a href="edit_vehicle.php?vehicle_id=<?= $row['vehicle_id']; ?>"
                           class="action">
                            <i class="fa fa-pen"></i>
                        </a>

                        <a href="delete_vehicle.php?vehicle_id=<?= $row['vehicle_id']; ?>"
                           class="action delete"
                           onclick="return confirm('Delete this vehicle?');">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</section>

<footer>
    © 2025 binJe Wheels — Admin Vehicle Management
</footer>

</body>
</html>
