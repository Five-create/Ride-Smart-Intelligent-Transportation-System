<?php
session_start();

/* ===============================
   SECURITY
   =============================== */
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

/* ===============================
   DATABASE
   =============================== */
$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);

/* ===============================
   FETCH BOOKINGS
   =============================== */
$sql = "SELECT trip_id, passenger_name, passenger_count, pickup_location,
               destination_location, status, driver_username
        FROM trip_requests
        ORDER BY date_time_requested DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Passenger Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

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
            display: flex
        }

        /* ===== SIDEBAR (FULL) ===== */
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
            font-weight: 700;
            color: rgba(255, 255, 255, .4);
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
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: var(--royal-blue);
            margin-bottom: 25px;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            max-width: 420px;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            text-align: center;
        }

        /* TABLE */
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee
        }

        th {
            text-transform: uppercase;
            font-size: 11px;
            color: var(--slate)
        }

        tbody tr:hover {
            background: #f9f9f9
        }

        /* STATUS */
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            color: white;
        }

        .Pending {
            background: #999
        }

        .Accepted {
            background: #36A2EB
        }

        .Onride {
            background: #FF9800
        }

        .Completed {
            background: #4CAF50
        }

        .Cancelled {
            background: #F44336
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="admin-avatar">
                <?= substr($_SESSION['admin_username'] ?? 'A', 0, 1) ?>
            </div>
            <div>
                <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></strong><br>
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
                <div class="nav-item">
                    <span class="material-icons">people</span>Passengers
                    <span class="material-icons">expand_more</span>
                </div>
                <div class="dropdown-menu">
                    <a href="passenger_info.php">Passenger Information</a>
                    <a href="tricycle.php">Passenger Complaints</a>
                </div>
            </div>

            <a href="bookings.php" class="nav-item active">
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

    <!-- MAIN CONTENT -->
    <main class="main">

        <h1 class="page-title">Passenger Booking Information</h1>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search booking..." onkeyup="searchTable()">
        </div>

        <div class="container">
            <table id="bookingTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Passenger</th>
                        <th>Count</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th>Driver</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()):
                        $status = ucfirst(strtolower($row['status']));
                        ?>
                        <tr>
                            <td>#<?= $row['trip_id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['passenger_name']) ?></strong></td>
                            <td><?= $row['passenger_count'] ?></td>
                            <td><?= htmlspecialchars($row['pickup_location']) ?></td>
                            <td><?= htmlspecialchars($row['destination_location']) ?></td>
                            <td><?= $row['driver_username'] ?: '<i>Unassigned</i>' ?></td>
                            <td><span class="status <?= $status ?>"><?= $status ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

    <script>
        function searchTable() {
            const f = document.getElementById("searchInput").value.toUpperCase();
            document.querySelectorAll("#bookingTable tbody tr").forEach(r => {
                r.style.display = r.innerText.toUpperCase().includes(f) ? "" : "none";
            });
        }
    </script>

</body>

</html>

<?php $conn->close(); ?>