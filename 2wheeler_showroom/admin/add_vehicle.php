<?php
session_start();
include "../config/db.php";

/* ---------- ADMIN SECURITY ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$error = "";

/* ---------- HANDLE FORM SUBMIT ---------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name        = trim($_POST['name']);
    $type        = trim($_POST['type']);
    $price       = intval($_POST['price']);
    $quantity    = intval($_POST['quantity']);
    $engine_cc   = trim($_POST['engine_cc']);
    $mileage     = trim($_POST['mileage']);
    $transmission= trim($_POST['transmission']);
    $description = trim($_POST['description']);
    $image       = trim($_POST['image']); // image filename only

    if ($name && $type && $price > 0) {

        $sql = "
            INSERT INTO vehicles
            (name, type, price, quantity, engine_cc, mileage, transmission, description, image)
            VALUES
            ('$name', '$type', $price, $quantity, '$engine_cc', '$mileage', '$transmission', '$description', '$image')
        ";

        if (mysqli_query($conn, $sql)) {
            header("Location: vehicles.php");
            exit;
        } else {
            $error = "Failed to add vehicle: " . mysqli_error($conn);
        }
    } else {
        $error = "Please fill all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Vehicle | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "../navbar.php"; ?>

<section class="booking-page">

    <h2>Add New Vehicle</h2>
    <p class="subtitle">Enter vehicle details to add it to the showroom</p>

    <?php if ($error): ?>
        <p style="color:red;text-align:center;margin-bottom:15px;">
            <?= $error; ?>
        </p>
    <?php endif; ?>

    <div class="booking-card" style="max-width:750px;">

        <form method="POST">

            <!-- Vehicle Name -->
            <div class="form-group">
                <label>Vehicle Name</label>
                <input type="text" name="name" required>
            </div>

            <!-- Type + Price -->
            <div class="form-row">
                <div class="form-group">
                    <label>Vehicle Type</label>
                    <select name="type" required>
                        <option value="">Select type</option>
                        <option value="scooter">Scooter</option>
                        <option value="motorcycle">Motorcycle</option>
                        <option value="electric">Electric</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" required>
                </div>
            </div>

            <!-- Quantity -->
            <div class="form-group">
                <label>Quantity Available</label>
                <input type="number" name="quantity" required>
            </div>

            <!-- Engine + Mileage -->
            <div class="form-row">
                <div class="form-group">
                    <label>Engine / Battery</label>
                    <input type="text" name="engine_cc" placeholder="125cc / 3.7kWh">
                </div>

                <div class="form-group">
                    <label>Mileage / Range</label>
                    <input type="text" name="mileage" placeholder="65 km/l or 150 km">
                </div>
            </div>

            <!-- Transmission -->
            <div class="form-group">
                <label>Transmission</label>
                <select name="transmission">
                    <option value="">Select</option>
                    <option value="Manual">Manual</option>
                    <option value="Automatic">Automatic</option>
                </select>
            </div>

            <!-- Image -->
            <div class="form-group">
                <label>Image Filename</label>
                <input type="text" name="image" placeholder="bike1.jpg">
            </div>

            <!-- Description -->
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"
                    style="padding:12px;border-radius:8px;border:1px solid #d1d5db;"></textarea>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <button type="submit" class="btn primary">
                    Save Vehicle
                </button>

                <a href="vehicles.php" class="btn secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</section>

<footer>
    © 2025 binJe Wheels — Add Vehicle
</footer>

</body>
</html>
