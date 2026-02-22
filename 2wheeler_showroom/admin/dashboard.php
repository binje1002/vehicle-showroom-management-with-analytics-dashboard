<?php
session_start();
include "../config/db.php";

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* ---------- KPI QUERIES ---------- */
$totalVehicles = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM vehicles")
)['c'];

$totalBookings = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings")
)['c'];

$totalCustomers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='customer'")
)['c'];

$totalSales = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(v.price) AS total
         FROM bookings b
         JOIN vehicles v ON b.vehicle_id = v.vehicle_id
         WHERE b.status='Approved'"
    )
)['total'] ?? 0;

/* ---------- MONTHLY BOOKINGS ---------- */
$monthlyLabels = [];
$monthlyCounts = [];

$monthlyQ = mysqli_query(
    $conn,
    "SELECT DATE_FORMAT(booking_date,'%b') AS m, COUNT(*) AS c
     FROM bookings
     GROUP BY m
     ORDER BY MIN(booking_date)"
);

while ($r = mysqli_fetch_assoc($monthlyQ)) {
    $monthlyLabels[] = $r['m'];
    $monthlyCounts[] = $r['c'];
}

/* ---------- TOP VEHICLES ---------- */
$vehicleLabels = [];
$vehicleCounts = [];

$topQ = mysqli_query(
    $conn,
    "SELECT v.name, COUNT(*) AS c
     FROM bookings b
     JOIN vehicles v ON b.vehicle_id = v.vehicle_id
     WHERE b.status='Approved'
     GROUP BY v.name"
);

while ($r = mysqli_fetch_assoc($topQ)) {
    $vehicleLabels[] = $r['name'];
    $vehicleCounts[] = $r['c'];
}

/* ---------- SALES BY VEHICLE TYPE ---------- */
$typeLabels = [];
$typeSales  = [];

$typeQ = mysqli_query(
    $conn,
    "SELECT v.type, SUM(v.price) AS total
     FROM bookings b
     JOIN vehicles v ON b.vehicle_id = v.vehicle_id
     WHERE b.status='Approved'
     GROUP BY v.type"
);

while ($r = mysqli_fetch_assoc($typeQ)) {
    $typeLabels[] = ucfirst($r['type']);
    $typeSales[]  = $r['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include "../navbar.php"; ?>

<section class="dashboard">

    <div class="dashboard-header">
        <h2>Admin Dashboard</h2>
        <p class="subtitle">Live showroom analytics</p>
    </div>

    <!-- KPI ROW -->
    <div class="kpi-row">
        <div class="dash-card">
            <i class="fa-solid fa-motorcycle"></i>
            <h3><?= $totalVehicles ?></h3>
            <span>Total Vehicles</span>
        </div>

        <div class="dash-card">
            <i class="fa-solid fa-calendar-check"></i>
            <h3><?= $totalBookings ?></h3>
            <span>Total Bookings</span>
        </div>

        <div class="dash-card">
            <i class="fa-solid fa-users"></i>
            <h3><?= $totalCustomers ?></h3>
            <span>Customers</span>
        </div>

        <div class="dash-card">
            <i class="fa-solid fa-indian-rupee-sign"></i>
            <h3>₹ <?= number_format($totalSales) ?></h3>
            <span>Total Sales Amount</span>
        </div>
    </div>

    <!-- CHART ROW -->
    <div class="chart-row">

        <!-- Monthly Bookings -->
        <div class="analytics-card expandable" onclick="openChart(this)">
            <h3>Monthly Bookings</h3>
            <canvas id="monthlyBookings"></canvas>
        </div>

        <!-- Top Vehicles -->
        <div class="analytics-card expandable" onclick="openChart(this)">
            <h3>Top Vehicles</h3>
            <canvas id="topVehicles"></canvas>
        </div>

        <!-- Sales by Vehicle Type (REPLACED) -->
        <div class="analytics-card expandable" onclick="openChart(this)">
            <h3>Sales by Vehicle Type</h3>
            <canvas id="salesByType"></canvas>
        </div>

    </div>
</section>

<div id="chartOverlay" class="chart-overlay" onclick="closeChart()"></div>

<footer>
    © 2025 binJe Wheels — Admin Dashboard
</footer>

<script>
let charts = [];

/* Monthly Bookings */
charts.push(new Chart(document.getElementById("monthlyBookings"), {
    type: "bar",
    data: {
        labels: <?= json_encode($monthlyLabels) ?>,
        datasets: [{
            label: "Bookings",
            data: <?= json_encode($monthlyCounts) ?>
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
}));

/* Top Vehicles */
charts.push(new Chart(document.getElementById("topVehicles"), {
    type: "pie",
    data: {
        labels: <?= json_encode($vehicleLabels) ?>,
        datasets: [{
            data: <?= json_encode($vehicleCounts) ?>
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
}));

/* Sales by Vehicle Type */
charts.push(new Chart(document.getElementById("salesByType"), {
    type: "doughnut",
    data: {
        labels: <?= json_encode($typeLabels) ?>,
        datasets: [{
            data: <?= json_encode($typeSales) ?>
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
}));

/* FULLSCREEN */
function openChart(card) {
    document.getElementById("chartOverlay").style.display = "block";
    card.classList.add("fullscreen");
    setTimeout(() => charts.forEach(c => c.resize()), 300);
}

function closeChart() {
    document.getElementById("chartOverlay").style.display = "none";
    document.querySelectorAll(".analytics-card.fullscreen")
        .forEach(c => c.classList.remove("fullscreen"));
    setTimeout(() => charts.forEach(c => c.resize()), 300);
}
</script>

</body>
</html>
