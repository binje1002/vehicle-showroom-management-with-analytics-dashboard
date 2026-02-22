<?php
session_start();
include "../config/db.php";

/* ---------- ADMIN SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ---------- FETCH CUSTOMERS + BOOKING COUNT ---------- */
$query = "
    SELECT 
        u.user_id,
        u.full_name,
        u.email,
        COUNT(b.booking_id) AS total_bookings
    FROM users u
    LEFT JOIN bookings b ON u.user_id = b.user_id
    WHERE u.role = 'customer'
    GROUP BY u.user_id
    ORDER BY u.full_name
";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<section class="page">

    <!-- PAGE HEADER -->
    <div class="page-header center">
        <h2>Customers</h2>
        <p class="subtitle">Registered showroom customers</p>
    </div>

    <!-- TABLE CARD -->
    <div class="table-card">

        <table class="data-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Total Bookings</th>
                <th style="text-align:center;">Action</th>
            </tr>
            </thead>

            <tbody>
            <?php
            $i = 1;
            if ($result && mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
            ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= $row['total_bookings']; ?></td>
                    <td style="text-align:center;">
                        <a href="customer_details.php?user_id=<?= $row['user_id']; ?>"
                           class="btn primary small">
                            <i class="fa fa-eye"></i> View Details
                        </a>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="5" style="text-align:center;color:#6b7280;">
                        No customers found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>
</section>

<footer>
    © 2025 binJe Wheels — Customer Records
</footer>

</body>
</html>
