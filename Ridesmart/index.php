<?php
session_start();

$conn = new mysqli(
    "localhost",
    "u438683213_ridesmart_app",
    "RideSmart12345",
    "u438683213_ridesmart"
);
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$error = "";

// Clear error message on reload
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['login_error']);
}

// Simulated admin credentials (replace with DB later)
$valid_username = "admin";
$valid_password = "admin123";

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        if ($username === $valid_username && $password === $valid_password) {
            $_SESSION['is_admin'] = true;
            $_SESSION['admin_username'] = $username;
            unset($_SESSION['login_error']);
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid username or password.";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Please enter both username and password.";
        header("Location: login.php");
        exit();
    }
}

if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --royal-blue: #24368E;
            --vibrant-yellow: #FFF200;
            --bg: #F0F2F5;
            --text: #111;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== LOGIN CARD ===== */
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }

        .login-card {
            background: #fff;
            border-radius: 18px;
            padding: 45px 40px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
            text-align: center;
        }

        /* Logo */
        .logo {
            width: 110px;
            margin-bottom: 20px;
        }

        /* Title */
        .login-card h2 {
            margin: 0 0 25px;
            font-size: 26px;
            color: var(--royal-blue);
            font-weight: 700;
        }

        /* Inputs */
        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        /* Button */
        button {
            width: 100%;
            padding: 14px;
            margin-top: 10px;
            background: var(--royal-blue);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #1b2a73;
        }

        /* Error */
        .error {
            margin-top: 18px;
            color: #c62828;
            font-weight: 600;
            font-size: 14px;
        }
    </style>

    <script>
        // Prevent back after logout
        if (window.history && window.history.pushState) {
            window.history.pushState(null, null, location.href);
            window.onpopstate = function () {
                window.history.pushState(null, null, location.href);
            };
        }
    </script>
</head>

<body>

    <div class="login-wrapper">
        <div class="login-card">

            <!-- Logo -->
            <img src="ridesmart.png" alt="RideSmart Logo" class="logo">

            <h2>Administrator Login</h2>

            <form method="POST" action="login.php" autocomplete="off">

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter admin username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button type="submit">Sign In</button>
            </form>

                <?php if (!empty($error)): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

        </div>
    </div>

</body>

</html>