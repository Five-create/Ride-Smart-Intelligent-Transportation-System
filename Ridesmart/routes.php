<?php
session_start();

$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);
/* ===============================
   ADMIN SESSION
   =============================== */
if (!isset($_SESSION['is_admin'])) {
    $_SESSION['is_admin'] = true;
    $_SESSION['admin_username'] = $_SESSION['admin_username'] ?? 'Admin';
}

/* ===============================
   AJAX: GET DRIVERS (CADIZ CITY PROPER ONLY)
   =============================== */
if (isset($_GET['action']) && $_GET['action'] === 'get_drivers') {
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    header('Content-Type: application/json');

    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit();
    }

    $conn = new mysqli("localhost", "root", "", "tricycles_db");
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit();
    }

    // ✅ ONLY Cadiz City Proper
    $sql = "
        SELECT 
            CONCAT(first_name, ' ', last_name) AS name,
            lat,
            lng
        FROM drivers
        WHERE online = 1
          AND city = 'Cadiz City Proper'
          AND lat IS NOT NULL
          AND lng IS NOT NULL
          AND lat <> ''
          AND lng <> ''
    ";

    $res = $conn->query($sql);
    $drivers = [];

    while ($row = $res->fetch_assoc()) {
        $drivers[] = [
            'name' => $row['name'],
            'lat' => (float) $row['lat'],
            'lng' => (float) $row['lng']
        ];
    }

    $conn->close();
    echo json_encode($drivers);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Active Drivers – Cadiz City Proper</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --royal-blue: #24368E;
            --vibrant-yellow: #FFF200;
            --bg: #F0F2F5;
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

        /* ===== SIDEBAR (EXACT DASHBOARD STYLE) ===== */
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
            padding: 25px;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: var(--royal-blue);
        }

        #searchBox {
            text-align: center;
            margin-bottom: 10px
        }

        #searchInput {
            padding: 8px;
            width: 300px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        #searchStatus {
            display: block;
            font-size: 13px;
            margin-top: 4px
        }

        #map {
            width: 100%;
            height: 80vh;
            border-radius: 12px;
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

            <a href="dashboard.php" class="nav-item">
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
            <a href="logout.php" class="nav-item" style="color:#ff6b6b">
                <span class="material-icons">logout</span>Logout
            </a>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">

        <h2>Active Drivers – Cadiz City Proper</h2>

        <div id="searchBox">
            <input id="searchInput" placeholder="Search driver..." />
            <span id="searchStatus"></span>
        </div>

        <div id="map"></div>

    </main>

    <script>
        let map, markers = [], infoWindows = [], drivers = [];

        /* ===== CADIZ CITY PROPER ===== */
        const cadizCenter = { lat: 10.9461, lng: 123.2880 };
        const cadizBounds = {
            north: 10.9700,
            south: 10.9250,
            east: 123.3150,
            west: 123.2600
        };

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: cadizCenter,
                zoom: 14,
                minZoom: 13,
                maxZoom: 18,
                restriction: {
                    latLngBounds: cadizBounds,
                    strictBounds: true
                }
            });

            drivers.forEach(d => {
                const m = new google.maps.Marker({
                    position: { lat: d.lat, lng: d.lng },
                    map,
                    title: d.name
                });
                const iw = new google.maps.InfoWindow({ content: `<strong>${d.name}</strong>` });
                m.addListener("click", () => {
                    infoWindows.forEach(i => i.close());
                    iw.open(map, m);
                });
                markers.push(m);
                infoWindows.push(iw);
            });

            document.getElementById("searchInput").addEventListener("input", e => {
                const q = e.target.value.toLowerCase();
                let found = 0;
                markers.forEach((m, i) => {
                    if (drivers[i].name.toLowerCase().includes(q)) {
                        m.setMap(map); found++;
                    } else {
                        m.setMap(null); infoWindows[i].close();
                    }
                });
                document.getElementById("searchStatus").textContent =
                    found ? `${found} result(s)` : "No driver found";
            });
        }

        fetch('<?= basename(__FILE__) ?>?action=get_drivers')
            .then(r => r.json())
            .then(d => {
                if (d.error) { alert(d.error); return; }
                drivers = d;
                initMap();
            });
    </script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAD68dDQwRLZKkVN-UDZjHEw-0AYMIPpic&callback=initMap"
        async defer></script>

</body>

</html>