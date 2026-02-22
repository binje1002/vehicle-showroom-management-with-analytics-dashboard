<?php
session_start();
include "../config/db.php";

/* ---------- REDIRECT IF LOGGED IN ---------- */
if (isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $city      = trim($_POST['city']);
    $password  = trim($_POST['password']);
    $confirm   = trim($_POST['confirm_password']);

    if ($password !== $confirm) {
        $error = "Passwords do not match";
    } else {

        /* CHECK EXISTING EMAIL */
        $check = mysqli_query(
            $conn,
            "SELECT user_id FROM users WHERE email='$email' LIMIT 1"
        );

        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered";
        } else {

            /* INSERT CUSTOMER */
            $sql = "
                INSERT INTO users 
                (full_name, email, phone, city, password, role) 
                VALUES 
                ('$full_name', '$email', '$phone', '$city', '$password', 'customer')
            ";

            if (mysqli_query($conn, $sql)) {
                $success = "Registration successful. Please login.";
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- LOCAL UI ONLY -->
    <style>
        .register-wrapper {
            max-width: 420px;
            margin: 90px auto;
        }

        .register-box {
            background: #fff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.12);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 6px;
        }

        .register-box p {
            text-align: center;
            color: #6b7280;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .register-box input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .register-links {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .register-links a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="register-wrapper">
    <div class="register-box">

        <h2>Create Account</h2>
        <p>Register as a customer to book vehicles</p>

        <?php if ($error): ?>
            <p style="color:red; text-align:center; margin-bottom:15px;">
                <?= $error; ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color:green; text-align:center; margin-bottom:15px;">
                <?= $success; ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Mobile Number" required>
            <input type="text" name="city" placeholder="City" required>

            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <button class="btn primary" style="width:100%;">
                <i class="fa fa-user-plus"></i> Register
            </button>
        </form>

        <div class="register-links">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>
</div>

<footer>
    © 2025 binJe Wheels — Customer Registration
</footer>

</body>
</html>
