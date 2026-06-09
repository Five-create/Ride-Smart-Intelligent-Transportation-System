<?php
session_start();

/* ===============================
   CACHE & SECURITY
   =============================== */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Settings</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --royal-blue: #24368E;
            --vibrant-yellow: #FFF200;
            --bg: #F0F2F5;
            --slate: #6F7170;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: Inter, sans-serif;
            background: var(--bg);
            display: flex;
        }

        /* ===== SIDEBAR (DASHBOARD EXACT) ===== */
        .sidebar {
            width: 280px;
            background: var(--royal-blue);
            color: white;
            height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 30px 25px;
            display: flex;
            gap: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            background: var(--vibrant-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--royal-blue);
            font-weight: 700;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 0
        }

        .menu-label {
            padding: 10px 25px;
            font-size: 11px;
            color: rgba(255, 255, 255, .4);
            font-weight: 700;
        }

        .nav-item {
            padding: 14px 25px;
            display: flex;
            gap: 15px;
            align-items: center;
            color: rgba(255, 255, 255, .7);
            text-decoration: none;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(255, 255, 255, .1);
            color: var(--vibrant-yellow);
            font-weight: 600;
        }

        .dropdown-menu {
            max-height: 0;
            overflow: hidden;
            background: rgba(0, 0, 0, .2);
            transition: .3s;
        }

        .dropdown:hover .dropdown-menu {
            max-height: 200px
        }

        .dropdown-menu a {
            padding: 12px 60px;
            display: block;
            color: rgba(255, 255, 255, .6);
            text-decoration: none;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        /* ===== MAIN ===== */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--royal-blue);
        }

        .settings-box {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .05);
            max-width: 1000px;
            margin: 0 auto 40px;
        }

        .settings-box h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            background: var(--royal-blue);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            opacity: .9
        }

        .feedback {
            text-align: center;
            margin-top: 15px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="admin-avatar">
                <?= substr($_SESSION['admin_username'], 0, 1) ?>
            </div>
            <div>
                <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong><br>
                <small>System Administrator</small>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Main Menu</div>

            <a href="dashboard.php" class="nav-item <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
                <span class="material-icons">dashboard</span>Dashboard
            </a>

            <div class="dropdown">
                <div class="nav-item">
                    <span class="material-icons">local_taxi</span>Drivers
                    <span class="material-icons">expand_more</span>
                </div>
                <div class="dropdown-menu">
                    <a href="drivers.php">Driver Registration</a>
                    <a href="drivers_list.php">Manage Drivers</a>
                </div>
            </div>

            <div class="dropdown">
                <div class="nav-item">
                    <span class="material-icons">people</span>Passengers
                    <span class="material-icons">expand_more</span>
                </div>
                <div class="dropdown-menu">
                    <a href="passenger_info.php">Passenger Info</a>
                    <a href="tricycle.php">Passenger Complaints</a>
                </div>
            </div>

            <a href="passenger_booking.php" class="nav-item">
                <span class="material-icons">confirmation_number</span>Bookings
            </a>

            <a href="routes.php" class="nav-item">
                <span class="material-icons">map</span>Live Tracking
            </a>

            <div class="menu-label">Management</div>
            <a href="setting.php" class="nav-item active">
                <span class="material-icons">settings</span>Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="index.php" class="nav-item" style="color:#ff6b6b">
                <span class="material-icons">logout</span>Logout
            </a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">

        <h2>Settings</h2>

        <!-- CHANGE PASSWORD -->
        <div class="settings-box">
            <h3>Change Admin Password</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" name="change_password">Update Password</button>
            </form>
        </div>

        <!-- CREATE ADMIN -->
        <div class="settings-box">
            <h3>Create New Admin Account</h3>
            <form method="POST">
                <div class="form-group">
                    <label>New Admin Username</label>
                    <input type="text" name="new_username" required>
                </div>
                <div class="form-group">
                    <label>New Admin Password</label>
                    <input type="password" name="new_admin_password" required>
                </div>
                <button type="submit" name="create_admin">Create Admin</button>
            </form>
        </div>

        <?php
        /* ===============================
           DATABASE CONNECTION
           =============================== */
        $conn = new mysqli(
            'localhost',
            'u438683213_ridesmart_app',
            'RideSmart12345',
            'u438683213_ridesmart'
        );

        /* CHANGE PASSWORD */
        if (isset($_POST['change_password'])) {
            $current = $_POST['current_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];
            $admin = $_SESSION['admin_username'];

            $stmt = $conn->prepare("SELECT password FROM admins WHERE username=?");
            $stmt->bind_param("s", $admin);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();

            if ($res && password_verify($current, $res['password'])) {
                if ($new === $confirm) {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $up = $conn->prepare("UPDATE admins SET password=? WHERE username=?");
                    $up->bind_param("ss", $hash, $admin);
                    $up->execute();
                    echo "<p class='feedback' style='color:green;'>✅ Password updated successfully</p>";
                } else {
                    echo "<p class='feedback' style='color:red;'>❌ Passwords do not match</p>";
                }
            } else {
                echo "<p class='feedback' style='color:red;'>❌ Incorrect current password</p>";
            }
        }

        /* CREATE ADMIN */
        if (isset($_POST['create_admin'])) {
            $user = $_POST['new_username'];
            $pass = password_hash($_POST['new_admin_password'], PASSWORD_DEFAULT);

            $check = $conn->prepare("SELECT id FROM admins WHERE username=?");
            $check->bind_param("s", $user);
            $check->execute();
            $exists = $check->get_result()->num_rows;

            if ($exists) {
                echo "<p class='feedback' style='color:red;'>❌ Username already exists</p>";
            } else {
                $ins = $conn->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
                $ins->bind_param("ss", $user, $pass);
                $ins->execute();
                echo "<p class='feedback' style='color:green;'>✅ New admin created</p>";
            }
        }

        $conn->close();
        ?>

    </main>
</body>

</html>