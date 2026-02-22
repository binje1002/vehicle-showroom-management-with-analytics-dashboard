<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* ===== NAVBAR SIZE TWEAK (LOCAL ONLY) ===== */
.navbar nav a {
    font-size: 17px;   /* increased from default */
    font-weight: 600;
}

.navbar nav a i {
    font-size: 17px;
}
</style>

<header class="navbar">
    <div class="brand">
        <img src="/2wheeler_showroom/assets/images/logo.png" alt="binJe Wheels">
        <span>binJe Wheels</span>
    </div>

    <nav>
        <?php if (!isset($_SESSION['role'])): ?>
            <!-- ===== GUEST ===== -->
            <a href="/2wheeler_showroom/index.php">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="/2wheeler_showroom/vehicles.php">
                <i class="fa-solid fa-motorcycle"></i> Vehicles
            </a>
            <a href="/2wheeler_showroom/auth/login.php">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </a>
            <a href="/2wheeler_showroom/auth/register.php">
                <i class="fa-solid fa-user-plus"></i> Register
            </a>

        <?php elseif ($_SESSION['role'] === 'customer'): ?>
            <!-- ===== CUSTOMER ===== -->
            <a href="/2wheeler_showroom/index.php">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="/2wheeler_showroom/vehicles.php">
                <i class="fa-solid fa-motorcycle"></i> Vehicles
            </a>
            <a href="/2wheeler_showroom/my_bookings.php">
                <i class="fa-solid fa-book"></i> My Bookings
            </a>
            <a href="/2wheeler_showroom/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>

        <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <!-- ===== ADMIN ===== -->
            <a href="/2wheeler_showroom/admin/dashboard.php">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="/2wheeler_showroom/admin/vehicles.php">
                <i class="fa-solid fa-motorcycle"></i> Vehicles
            </a>
            <a href="/2wheeler_showroom/admin/bookings.php">
                <i class="fa-solid fa-book"></i> Bookings
            </a>
            <a href="/2wheeler_showroom/admin/customers.php">
                <i class="fa-solid fa-users"></i> Customers
            </a>
            <a href="/2wheeler_showroom/admin/analytics.php">
                <i class="fa-solid fa-chart-line"></i> Analytics
            </a>
            <a href="/2wheeler_showroom/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        <?php endif; ?>
    </nav>
</header>
