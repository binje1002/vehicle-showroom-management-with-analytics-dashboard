<?php
session_start();
include "config/db.php";

/* ---------- SECURITY CHECK ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: auth/login.php");
    exit;
}

/* ---------- FORM SUBMIT CHECK ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: vehicles.php");
    exit;
}

/* ---------- GET DATA ---------- */
$user_id      = $_SESSION['user_id'];
$vehicle_id   = intval($_POST['vehicle_id']);
$booking_date = $_POST['booking_date'];
$showroom     = $_POST['showroom'];

/* ---------- CHECK VEHICLE AVAILABILITY ---------- */
$check = "SELECT quantity FROM vehicles WHERE vehicle_id = $vehicle_id";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) !== 1) {
    header("Location: vehicles.php");
    exit;
}

$vehicle = mysqli_fetch_assoc($result);

if ($vehicle['quantity'] <= 0) {
    header("Location: vehicles.php");
    exit;
}

/* ---------- INSERT BOOKING (STATUS = PENDING) ---------- */
$insert = "
    INSERT INTO bookings 
(user_id, vehicle_id, booking_date, showroom_location, status, created_at) 
VALUES 
($user_id, $vehicle_id, '$booking_date', '$showroom', 'Pending', NOW())
";

if (!mysqli_query($conn, $insert)) {
    die("Booking failed: " . mysqli_error($conn));
}

/* ---------- UPDATE VEHICLE STOCK ---------- */
$update = "
    UPDATE vehicles 
    SET quantity = quantity - 1 
    WHERE vehicle_id = $vehicle_id
";
mysqli_query($conn, $update);

/* ---------- REDIRECT ---------- */
header("Location: my_bookings.php");
exit;
