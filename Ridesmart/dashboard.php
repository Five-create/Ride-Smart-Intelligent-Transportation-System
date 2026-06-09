<?php
session_start();

/* ===============================
   DATABASE CONNECTION
   =============================== */
$conn = new mysqli(
    "localhost",
    "u438683213_ridesmart_app",
    "RideSmart12345",
    "u438683213_ridesmart"
);

/* ===============================
   ADMIN SESSION
   =============================== */
if (!isset($_SESSION['admin_username'])) {
    $_SESSION['is_admin'] = true;
    $_SESSION['admin_username'] = 'Super Admin';
}

/* ===============================
   DRIVERS (METRICS + MAP)
   =============================== */
$drivers = [];
$res = $conn->query("SELECT is_online, lat, lng FROM drivers");
while ($row = $res->fetch_assoc()) {
    $drivers[] = $row;
}

$totalDrivers = count($drivers);
$activeDrivers = count(array_filter($drivers, fn($d) => $d['is_online'] == 1));

/* ===============================
   TOTAL BOOKINGS
   =============================== */
$totalBookings = (int) $conn
    ->query("SELECT COUNT(*) AS total FROM trip_requests")
    ->fetch_assoc()['total'];

/* ===============================
   DAILY BOOKINGS (RED / BLUE)
   =============================== */
$sqlDaily = "
SELECT 
    DATE(t.date_time_requested) AS booking_date,
    SUM(CASE WHEN d.color = 'Red' THEN 1 ELSE 0 END) AS red_count,
    SUM(CASE WHEN d.color = 'Blue' THEN 1 ELSE 0 END) AS blue_count,
    COUNT(*) AS total
FROM trip_requests t
LEFT JOIN drivers d ON d.username = t.driver_username
GROUP BY booking_date
ORDER BY booking_date DESC
LIMIT 7
";

$daily = [];
$res = $conn->query($sqlDaily);
while ($row = $res->fetch_assoc()) {
    $daily[] = $row;
}
$daily = array_reverse($daily);

/* ===============================
   CHART DATA
   =============================== */
$labels = [];
$values = [];
$pointColors = [];
$tooltipData = [];

$max = max(array_column($daily, 'total')) ?: 1;

foreach ($daily as $d) {
    $labels[] = date('M d', strtotime($d['booking_date']));
    $values[] = round(($d['total'] / $max) * 100, 2);
    $pointColors[] = ($d['red_count'] >= $d['blue_count'])
        ? '#C62828'
        : '#24368E';
    $tooltipData[] = $d;
}

/* ===============================
   RECENT TRIPS
   =============================== */
$recentTrips = [];
$res = $conn->query("
SELECT passenger_name, driver_username, status, date_time_requested
FROM trip_requests
ORDER BY date_time_requested DESC
LIMIT 6
");
while ($row = $res->fetch_assoc()) {
    $recentTrips[] = $row;
}

$jsDrivers = json_encode($drivers, JSON_NUMERIC_CHECK);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .metrics {
            display: flex;
            gap: 20px;
            margin-bottom: 30px
        }

        .metric-card {
            flex: 1;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            border-left: 6px solid var(--royal-blue);
            text-decoration: none;
            color: #000;
        }

        .metric-card.yellow {
            border-left-color: var(--vibrant-yellow)
        }

        .metric-card.teal {
            border-left-color: #4CB08C
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .card-unit {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
        }

        #map {
            height: 250px;
            border-radius: 10px;
            cursor: pointer
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee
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

            <a href="dashboard.php" class="nav-item active">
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

    <!-- ===== MAIN ===== -->
    <main class="main-content">



        <div class="metrics">
            <a href="drivers_list.php" class="metric-card">
                <h4>Total Drivers</h4>
                <div style="font-size:32px;font-weight:800"><?= $totalDrivers ?></div>
            </a>
            <a href="passenger_booking.php" class="metric-card yellow">
                <h4>Total Bookings</h4>
                <div style="font-size:32px;font-weight:800"><?= $totalBookings ?></div>
            </a>
            <div class="metric-card teal">
                <h4>Active Drivers</h4>
                <div style="font-size:32px;font-weight:800"><?= $activeDrivers ?></div>
            </div>
        </div>

        <div class="content-grid">

            <div class="card-unit">
                <h3>Bookings Progress (Daily %)</h3>
                <canvas id="bookingChart" height="250"></canvas>
            </div>

            <div class="card-unit" onclick="location.href='routes.php'">
                <h3>MAP</h3>
                <div id="map"></div>
            </div>

            <div class="card-unit" style="grid-column:span 2">
                <h3>Recent Trip Requests</h3>
                <table>
                    <?php foreach ($recentTrips as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['passenger_name']) ?></td>
                            <td><?= htmlspecialchars($r['driver_username'] ?: 'Unassigned') ?></td>
                            <td><?= strtoupper($r['status']) ?></td>
                            <td><?= date('h:i A', strtotime($r['date_time_requested'])) ?></td>
                        </tr>
                    <?php endforeach ?>
                </table>
            </div>

        </div>
    </main>

    <script>
        const tooltipData = <?= json_encode($tooltipData) ?>;

        new Chart(document.getElementById('bookingChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    data: <?= json_encode($values) ?>,
                    borderColor: '#24368E',
                    pointBackgroundColor: <?= json_encode($pointColors) ?>,
                    pointRadius: 7,
                    fill: true,
                    tension: .4
                }]
            },
            options: {
                scales: { y: { max: 100, ticks: { callback: v => v + '%' } } },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: c => {
                                const d = tooltipData[c.dataIndex];
                                return `Red: ${d.red_count} | Blue: ${d.blue_count} | Total: ${d.total}`;
                            }
                        }
                    }
                }
            }
        });

        function initMap() {
            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: 14,
                center: { lat: 10.697, lng: 122.856 }
            });

            const drivers = <?= $jsDrivers ?>;
            drivers.forEach(d => {
                if (d.lat && d.lng) {
                    new google.maps.Marker({
                        position: { lat: +d.lat, lng: +d.lng },
                        map: map
                    });
                }
            });
        }
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAD68dDQwRLZKkVN-UDZjHEw-0AYMIPpic&callback=initMap"
        async defer></script>
</body>

</html>