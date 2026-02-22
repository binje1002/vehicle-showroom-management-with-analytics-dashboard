<?php
$host = "localhost";
$user = "root";
$pass = "root123";
$db   = "binje_wheels_project";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
