<?php
session_start();
include "../config/db.php";

/* ===== ADMIN SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Analytics | binJe Wheels</title>
<link rel="stylesheet" href="../assets/css/style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- INTERNAL CSS (ONLY THIS PAGE) -->
    <style>
        body {
            background: #f1f5f9;
        }

        .page {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            margin-bottom: 6px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }

        /* ===== GRID ===== */
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 28px;
        }

        .chart-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            height: 360px;
            cursor: pointer;
            position: relative;
        }

        .chart-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .chart-card canvas {
            width: 100% !important;
            height: 100% !important;
        }

        /* SIZES */
        .wide { grid-column: span 6; }
        .medium { grid-column: span 4; }
        .full { grid-column: span 12; height: 420px; }

        /* FULLSCREEN */
        .chart-card.fullscreen {
            position: fixed;
            inset: 60px;
            z-index: 9999;
            height: auto;
            border-radius: 26px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 9998;
            display: none;
        }
    </style>
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="page">
    <h2>Analytics</h2>
    <p class="subtitle">Live business insights from showroom data</p>

    <div class="chart-grid">

        <!-- 1 -->
        <div class="chart-card wide" onclick="openChart(this)">
            <h3>Monthly Bookings</h3>
            <canvas id="monthlyBookings"></canvas>
        </div>

        <!-- 2 -->
        <div class="chart-card wide" onclick="openChart(this)">
            <h3>Monthly Revenue (₹)</h3>
            <canvas id="monthlyRevenue"></canvas>
        </div>

        <!-- 3 -->
        <div class="chart-card medium" onclick="openChart(this)">
            <h3>Bookings by Status</h3>
            <canvas id="statusChart"></canvas>
        </div>

        <!-- 4 -->
        <div class="chart-card medium" onclick="openChart(this)">
            <h3>Sales by Vehicle Type</h3>
            <canvas id="typeChart"></canvas>
        </div>

        <!-- 5 -->
        <div class="chart-card medium" onclick="openChart(this)">
            <h3>Showroom-wise Bookings</h3>
            <canvas id="showroomChart"></canvas>
        </div>

        <!-- 6 -->
        <div class="chart-card full" onclick="openChart(this)">
            <h3>Top Selling Vehicles (Approved)</h3>
            <canvas id="topVehicles"></canvas>
        </div>

    </div>
</div>

<div class="overlay" id="overlay" onclick="closeChart()"></div>

<footer>
    © 2025 binJe Wheels — Analytics
</footer>

<script>
let charts = [];

/* ===== CHARTS (DB READY – YOU WILL ADD DATA IN DB) ===== */

charts.push(new Chart(monthlyBookings, {
    type: "line",
    data: {
        labels: ["Jan", "Feb", "Mar"],
        datasets: [{
            label: "Bookings",
            data: [2, 1, 3],
            tension: 0.4
        }]
    }
}));

charts.push(new Chart(monthlyRevenue, {
    type: "bar",
    data: {
        labels: ["Jan", "Feb", "Mar"],
        datasets: [{
            label: "Revenue ₹",
            data: [320000, 80000, 210000]
        }]
    }
}));

charts.push(new Chart(statusChart, {
    type: "doughnut",
    data: {
        labels: ["Pending", "Approved", "Rejected"],
        datasets: [{
            data: [2, 4, 1]
        }]
    }
}));

charts.push(new Chart(typeChart, {
    type: "bar",
    data: {
        labels: ["Motorcycle", "Scooter", "Electric"],
        datasets: [{
            label: "Units Sold",
            data: [3, 2, 1]
        }]
    }
}));

charts.push(new Chart(showroomChart, {
    type: "bar",
    data: {
        labels: ["Mumbai", "Pune", "Nashik"],
        datasets: [{
            label: "Bookings",
            data: [3, 2, 1]
        }]
    }
}));

charts.push(new Chart(topVehicles, {
    type: "bar",
    data: {
        labels: ["Honda Shine", "RE Classic 350", "Ather 450X"],
        datasets: [{
            label: "Approved Sales",
            data: [2, 2, 1]
        }]
    },
    options: {
        indexAxis: "y"
    }
}));

/* ===== FULLSCREEN LOGIC ===== */
function openChart(card) {
    document.getElementById("overlay").style.display = "block";
    card.classList.add("fullscreen");
    setTimeout(() => charts.forEach(c => c.resize()), 300);
}

function closeChart() {
    document.getElementById("overlay").style.display = "none";
    document.querySelectorAll(".chart-card.fullscreen")
        .forEach(c => c.classList.remove("fullscreen"));
    setTimeout(() => charts.forEach(c => c.resize()), 300);
}
</script>

</body>
</html>
