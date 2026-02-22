<?php
session_start();
include "../config/db.php";

/* ---------- ADMIN SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ---------- HANDLE ACTIONS ---------- */
if (isset($_GET['action'], $_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    $action = $_GET['action'];

if ($action === 'approve' || $action === 'reject') {
    $status = ($action === 'approve') ? 'Approved' : 'Rejected';

    $update = "UPDATE bookings SET status='$status' WHERE booking_id=$booking_id";
    mysqli_query($conn, $update);
}


    header("Location: bookings.php");
    exit;
}

/* ---------- FETCH BOOKINGS ---------- */
$query = "
    SELECT 
        b.booking_id,
        b.booking_date,
        b.showroom_location,
        b.status,
        u.full_name,
        v.name AS vehicle_name
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN vehicles v ON b.vehicle_id = v.vehicle_id
    ORDER BY b.created_at DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<section class="booking-page">

    <h2 style="text-align:center;">Manage Bookings</h2>
    <p class="subtitle" style="text-align:center;">
        Approve or reject customer bookings
    </p>

    <div class="booking-card" style="max-width:1100px;">

        <table class="admin-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Date</th>
                <th>Showroom</th>
                <th>Status</th>
                <th style="text-align:center;">Actions</th>
            </tr>
            </thead>

            <tbody>
            <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                    <td><?= htmlspecialchars($row['vehicle_name']); ?></td>
                    <td><?= date("d-m-Y", strtotime($row['booking_date'])); ?></td>
                    <td><?= htmlspecialchars($row['showroom_location']); ?></td>
                    <td>
                        <?php if ($row['status'] === 'Pending'): ?>
                            <span class="badge pending">Pending</span>
                        <?php elseif ($row['status'] === 'Approved'): ?>
                            <span class="badge success">Approved</span>
                        <?php else: ?>
                            <span class="badge danger">Rejected</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <?php if ($row['status'] === 'Pending'): ?>
                            <a href="?action=approve&booking_id=<?= $row['booking_id']; ?>"
                               class="btn primary btn-sm">
                                <i class="fa fa-check"></i> Approve
                            </a>

                            <a href="?action=reject&booking_id=<?= $row['booking_id']; ?>"
                               class="btn secondary btn-sm">
                                <i class="fa fa-xmark"></i> Reject
                            </a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</section>

<footer>
    © 2025 binJe Wheels — Admin Booking Management
</footer>

</body>
</html>
