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
    <title>Driver Registration</title>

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

        /* ===== SIDEBAR ===== */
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
            margin-bottom: 25px;
            color: var(--royal-blue);
        }

        form {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            max-width: 1200px;
            margin: 0 auto 30px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .05);
        }

        .flex-row,
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 25px;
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
            <div class="admin-avatar"><?= substr($_SESSION['admin_username'], 0, 1) ?></div>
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
                <div class="nav-item active">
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
            <a href="setting.php" class="nav-item">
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

        <h2>Driver Registration</h2>

        <form method="POST">

            <div class="flex-row">
                <div class="form-group"><label>First Name</label><input type="text" name="first_name" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" required></div>
                <div class="form-group"><label>Last Name</label><input type="text" name="last_name" required></div>
            </div>

            <div class="flex-row">
                <div class="form-group"><label>Street</label><input type="text" name="street" required></div>
                <div class="form-group"><label>Barangay</label><input type="text" name="brgy" required></div>
                <div class="form-group"><label>City</label><input type="text" name="city" required></div>
            </div>

            <div class="flex-row">
                <div class="form-group"><label>Zip Code</label><input type="text" name="zipcode" required></div>
                <div class="form-group"><label>Age</label><input type="text" name="age" required></div>
                <div class="form-group"><label>Date of Birth</label><input type="date" name="dob" required></div>
            </div>

            <div class="flex-row">
                <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" required></div>
                <div class="form-group"><label>Emergency Contact</label><input type="text" name="emergency_contact"
                        required></div>
            </div>

            <div class="form-row">
                <div class="form-group"><label>Date of Registration</label><input type="date" name="registration_date"
                        required></div>
                <div class="form-group"><label>License Number</label><input type="text" name="license_number" required>
                </div>
                <div class="form-group"><label>Plate Number</label><input type="text" name="plate_number" required>
                </div>
                <div class="form-group">
                    <label>Color</label>
                    <select name="color" required>
                        <option value="" disabled selected>Select Color</option>
                        <option value="Red">Red</option>
                        <option value="Blue">Blue</option>
                    </select>
                </div>
            </div>

            <div class="flex-row">
                <div class="form-group"><label>Username (CTFRD ID)</label><input type="text" name="username" required>
                </div>
                <div class="form-group"><label>Default Password</label><input type="text" name="password" required>
                </div>
            </div>

            <button type="submit" name="add_driver">Add Driver</button>
        </form>

        <?php
        /* ===============================
           SAVE DRIVER (UNCHANGED LOGIC)
           =============================== */
        $conn = new mysqli(
            'localhost',
            'u438683213_ridesmart_app',
            'RideSmart12345',
            'u438683213_ridesmart'
        );

        if (isset($_POST['add_driver'])) {
            $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
        INSERT INTO drivers
        (first_name,middle_name,last_name,street,brgy,city,phone,age,dob,zipcode,
         registration_date,emergency_contact,license_number,plate_number,color,
         username,password_hash,last_password_change)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())
    ");

            $stmt->bind_param(
                "sssssssissssssssss",
                $_POST['first_name'],
                $_POST['middle_name'],
                $_POST['last_name'],
                $_POST['street'],
                $_POST['brgy'],
                $_POST['city'],
                $_POST['phone'],
                $_POST['age'],
                $_POST['dob'],
                $_POST['zipcode'],
                $_POST['registration_date'],
                $_POST['emergency_contact'],
                $_POST['license_number'],
                $_POST['plate_number'],
                $_POST['color'],
                $_POST['username'],
                $password_hash
            );

            echo $stmt->execute()
                ? "<p class='feedback' style='color:green'>✅ Driver added successfully</p>"
                : "<p class='feedback' style='color:red'>❌ Error adding driver</p>";
        }

        $conn->close();
        ?>

    </main>
</body>

</html>