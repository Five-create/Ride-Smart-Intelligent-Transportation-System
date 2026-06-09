<?php
session_start();

/* ===============================
   ADMIN AUTH GUARD
   =============================== */
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

/* ===============================
   DATABASE CONNECTION
   =============================== */
$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);

/* ===============================
   FETCH PASSENGERS
   =============================== */
$passengers = [];

$sql = "
    SELECT
        id,
        full_name,
        contact_number,
        email,
        created_at
    FROM passengers
    ORDER BY created_at DESC
";

$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $passengers[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Passenger Information</title>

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
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: var(--bg);
            display: flex;
        }

        /* ===== EXACT DASHBOARD SIDEBAR ===== */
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
        .main {
            margin-left: 280px;
            padding: 40px;
            width: 100%;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--royal-blue);
            margin-bottom: 25px;
        }

        /* ===== CARD / TABLE ===== */
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: var(--royal-blue);
            color: white;
            text-align: left;
        }

        tr:hover {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: var(--slate);
        }
    </style>
</head>

<body>

    <!-- ===== SIDEBAR (EXACT DASHBOARD COPY) ===== -->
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

            <a href="dashboard.php" class="nav-item">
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
                <div class="nav-item active">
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
            <a href="logout.php" class="nav-item" style="color:#ff6b6b">
                <span class="material-icons">logout</span>Logout
            </a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main">

        <div class="page-title">Passenger Information</div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Date Registered</th>
                    </tr>
                </thead>
                <tbody>
                                        <?php if (count($passengers)): ?>
                                            <?php foreach ($passengers as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($p['full_name']) ?></td>
                                <td><?= htmlspecialchars($p['email'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($p['contact_number'] ?? '—') ?></td>
                                <td><?= date("M d, Y", strtotime($p['created_at'])) ?></td>
                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty">No passengers found.</td>
                        </tr>
                                        <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

</body>

</html>