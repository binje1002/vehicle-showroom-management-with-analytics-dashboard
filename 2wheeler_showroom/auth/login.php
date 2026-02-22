<?php
session_start();
include "../config/db.php";

/* ---------- REDIRECT IF ALREADY LOGGED IN ---------- */
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);
    $login_type = $_POST['login_type']; // customer | admin

    $sql = "SELECT * FROM users 
            WHERE email='$email' AND role='$login_type' 
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        }
    }

    $error = "Invalid login credentials";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | binJe Wheels</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- LOCAL UI ONLY -->
    <style>
        .login-wrapper {
            max-width: 420px;
            margin: 90px auto;
        }

        .login-box {
            background: #fff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.12);
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 6px;
        }

        .login-box p {
            text-align: center;
            color: #6b7280;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* TABS */
        .login-tabs {
            display: flex;
            background: #f1f5f9;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .login-tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            color: #374151;
        }

        .login-tab.active {
            background: #2563eb;
            color: #fff;
        }

        .login-box input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        .login-box button {
            width: 100%;
            margin-top: 10px;
        }

        .login-links {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-links a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="login-wrapper">
    <div class="login-box">

        <h2>Login</h2>
        <p>Access your binJe Wheels account</p>

        <?php if ($error): ?>
            <p style="color:red; text-align:center; margin-bottom:15px;">
                <?= $error; ?>
            </p>
        <?php endif; ?>

        <!-- ROLE TABS -->
        <div class="login-tabs">
            <div class="login-tab active" onclick="setRole('customer')">
                Customer
            </div>
            <div class="login-tab" onclick="setRole('admin')">
                Admin
            </div>
        </div>

        <form method="POST">
            <input type="hidden" name="login_type" id="login_type" value="customer">

            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>

            <button class="btn primary">
                <i class="fa fa-right-to-bracket"></i> Login
            </button>
        </form>

        <div class="login-links">
            New user?
            <a href="register.php">Create an account</a>
        </div>

    </div>
</div>

<footer>
    © 2025 binJe Wheels — Secure Login
</footer>

<script>
function setRole(role) {
    document.getElementById("login_type").value = role;

    document.querySelectorAll(".login-tab").forEach(tab => {
        tab.classList.remove("active");
    });

    if (role === "customer") {
        document.querySelectorAll(".login-tab")[0].classList.add("active");
    } else {
        document.querySelectorAll(".login-tab")[1].classList.add("active");
    }
}
</script>

</body>
</html>
