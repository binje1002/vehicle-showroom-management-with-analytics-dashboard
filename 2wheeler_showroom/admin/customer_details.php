<?php
session_start();
include "../config/db.php";

/* ---------- ADMIN SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ---------- VALIDATE USER ID ---------- */
if (!isset($_GET['user_id'])) {
    header("Location: customers.php");
    exit;
}

$user_id = intval($_GET['user_id']);

/* ---------- FETCH CUSTOMER ---------- */
$customerQuery = "
    SELECT 
        u.full_name,
        u.email,
        u.phone,
        u.city,
        u.created_at,
        COUNT(b.booking_id) AS total_bookings
    FROM users u
    LEFT JOIN bookings b ON u.user_id = b.user_id
    WHERE u.user_id = $user_id AND u.role = 'customer'
    GROUP BY u.user_id
";
$customerResult = mysqli_query($conn, $customerQuery);

if (!$customerResult || mysqli_num_rows($customerResult) !== 1) {
    header("Location: customers.php");
    exit;
}

$customer = mysqli_fetch_assoc($customerResult);

/* ---------- FETCH BOOKING HISTORY ---------- */
$bookingQuery = "
    SELECT 
        v.name AS vehicle_name,
        b.booking_date,
        b.status
    FROM bookings b
    JOIN vehicles v ON b.vehicle_id = v.vehicle_id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
";
$bookingResult = mysqli_query($conn, $bookingQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Details | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="page">

    <!-- PAGE HEADER -->
    <div class="page-header center">
        <h2>Customer Details</h2>
        <p class="subtitle">Complete profile and booking history</p>
    </div>

    <!-- CUSTOMER INFO -->
    <div class="table-card" style="margin-bottom:30px;">
        <h3 style="margin-bottom:20px;">Profile Information</h3>

        <div class="details-grid">
            <div><strong>Name:</strong> <?= htmlspecialchars($customer['full_name']); ?></div>
            <div><strong>Email:</strong> <?= htmlspecialchars($customer['email']); ?></div>
            <div><strong>Phone:</strong> <?= htmlspecialchars($customer['phone']); ?></div>
            <div><strong>City:</strong> <?= htmlspecialchars($customer['city']); ?></div>
            <div><strong>Registered On:</strong> <?= date("d-m-Y", strtotime($customer['created_at'])); ?></div>
            <div><strong>Total Bookings:</strong> <?= $customer['total_bookings']; ?></div>
        </div>
    </div>

    <!-- BOOKING HISTORY -->
    <div class="table-card">
        <h3 style="margin-bottom:20px;">Booking History</h3>

        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if ($bookingResult && mysqli_num_rows($bookingResult) > 0):
                while ($row = mysqli_fetch_assoc($bookingResult)):
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['vehicle_name']); ?></td>
                    <td><?= date("d-m-Y", strtotime($row['booking_date'])); ?></td>
                    <td>
                        <?php if ($row['status'] === 'Pending'): ?>
                            <span class="badge pending">Pending</span>
                        <?php elseif ($row['status'] === 'Approved'): ?>
                            <span class="badge success">Approved</span>
                        <?php else: ?>
                            <span class="badge danger">Rejected</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="4" style="text-align:center;color:#6b7280;">
                        No bookings found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- BACK -->
    <div style="text-align:center;margin-top:30px;">
        <a href="customers.php" class="btn secondary">
            ← Back to Customers
        </a>
    </div>

</div>

<footer>
    © 2025 binJe Wheels — Customer Details
</footer>

</body>
</html>
