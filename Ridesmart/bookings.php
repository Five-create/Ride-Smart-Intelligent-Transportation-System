<?php
// bookings.php
// -------------------------------
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all drivers
$sql = "
    SELECT 
        d.id AS driver_id,
        d.first_name,
        d.last_name,
        d.plate_number,
        d.color,
        d.is_online,
        d.last_seen
    FROM drivers d
    ORDER BY d.first_name ASC
";
$result = $conn->query($sql);
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Booking Information</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        /* ---------------------- */
        /* GLOBAL STYLES          */
        /* ---------------------- */
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background: #e9edf0;
            color: #111;
        }

        /* ---------------------- */
        /* SIDEBAR (Match Passenger) */
        /* ---------------------- */
        .sidebar {
            width: 280px;
            background: #fffc00;
            padding: 30px 20px;
            border-top-right-radius: 40px;
            border-bottom-right-radius: 40px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .sidebar .admin-title {
            font-size: 1.9rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 20px;
        }

        .sidebar .menu {
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
            overflow: auto;
        }

        .sidebar .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #111;
            padding: 10px 12px;
            border-radius: 8px;
        }

        .sidebar .menu a:hover,
        .sidebar .menu a.active {
            background: #fff700; /* Matching the hover color from passenger page */
            font-weight: 600;
        }

        /* ---------------------- */
        /* MAIN CONTENT AREA      */
        /* ---------------------- */
        .main {
            margin-left: 0;
            padding: 26px;
            transition: margin-left 0.3s ease;
        }

        .main.shifted {
            margin-left: 280px;
        }

        /* ---------------------- */
        /* HEADER BAR            */
        /* ---------------------- */
        header {
            background-color: #fffc00;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        header h1 {
            margin: 0;
            color: #111;
            font-size: 1.8rem;
        }

        /* ---------------------- */
        /* SEARCH SECTION        */
        /* ---------------------- */
        .search-container {
            max-width: 1200px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: center;
        }

        .search-wrapper {
            position: relative;
            width: 100%;
            max-width: 500px;
        }

        .search-wrapper input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border-radius: 50px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-wrapper input:focus {
            border-color: #fffc00;
        }

        .search-wrapper .material-icons {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        /* ---------------------- */
        /* CONTAINER & TABLE     */
        /* ---------------------- */
        .container {
            max-width: 1000px;
            margin: 0 auto 40px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(10, 20, 40, 0.04);
            overflow: hidden;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #eee;
        }

        thead th {
            padding: 14px;
            text-align: left;
            font-weight: bold;
            color: #555;
        }

        tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f3f5;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        /* ---------------------- */
        /* STATUS BADGES         */
        /* ---------------------- */
        .online-badge {
            background-color: #28a745;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }

        .offline-badge {
            background-color: #ccc;
            color: #333;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 900;
        }

        .sidebar-overlay.active { display: block; }

        @media (max-width: 600px) {
            table, thead, tbody, th, td, tr { display: block; }
            thead { display: none; }
            tbody tr { margin-bottom: 15px; border: 1px solid #eee; border-radius: 12px; }
            td { display: flex; justify-content: space-between; padding: 10px; border: none; border-bottom: 1px solid #f9f9f9;}
            td:before { content: attr(data-label); font-weight: 600; }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="admin-title" onclick="toggleSidebar()" style="cursor:pointer">Admin</div>
        <nav class="menu">
            <a href="dashboard.php"><span class="material-icons">dashboard</span> Dashboard</a>
            <a href="tricycle.php"><span class="material-icons">group</span> Passenger Complaints</a>
            <a href="routes.php"><span class="material-icons">place</span> Routes & Schedules</a>
            <a href="bookings.php" class="active"><span class="material-icons">book_online</span> Driver Booking Info</a>
            <a href="drivers.php"><span class="material-icons">person</span> Drivers</a>
            <a href="setting.php"><span class="material-icons">settings</span> Settings</a>
        </nav>
    </aside>

    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <main class="main">
        <header>
            <h1 onclick="toggleSidebar()" style="cursor:pointer">Driver Booking Information</h1>
        </header>

        <div class="search-container">
            <div class="search-wrapper">
                <span class="material-icons">search</span>
                <input type="text" id="driverSearch" onkeyup="filterDrivers()" placeholder="Search driver or plate number...">
            </div>
        </div>

        <div class="container">
            <table id="driverTable">
                <thead>
                    <tr>
                        <th>Driver Name</th>
                        <th>Plate Number</th>
                        <th>Tricycle Color</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): 
                        $isOnline = (int) $row['is_online'] === 1;
                        $driverName = htmlspecialchars($row['first_name'] . " " . $row['last_name']);
                        $plate = htmlspecialchars($row['plate_number']);
                        $color = htmlspecialchars(strtolower($row['color']));

                        $colorStyle = '';
                        if ($color === 'red') { $colorStyle = 'color: red;'; } 
                        elseif ($color === 'blue') { $colorStyle = 'color: blue;'; } 
                        else { $colorStyle = 'color: #111;'; }
                    ?>
                        <tr>
                            <td data-label="Driver Name">
                                <strong><?= $driverName ?></strong>
                                <?php if ($isOnline): ?>
                                    <span class="online-badge">Online</span>
                                <?php else: ?>
                                    <span class="offline-badge">Offline</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Plate Number"><?= $plate ?></td>
                            <td data-label="Tricycle Color" style="<?= $colorStyle ?> font-weight:600;">
                                <?= ucfirst($color) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        // Sidebar Toggle Logic (Consistent with Passenger Booking)
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            const main = document.querySelector('.main');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('active');
            main.classList.toggle('shifted');
        }

        // Search Filter Function
        function filterDrivers() {
            let input = document.getElementById("driverSearch");
            let filter = input.value.toUpperCase();
            let table = document.getElementById("driverTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let tdName = tr[i].getElementsByTagName("td")[0];
                let tdPlate = tr[i].getElementsByTagName("td")[1];
                
                if (tdName || tdPlate) {
                    let textName = tdName.textContent || tdName.innerText;
                    let textPlate = tdPlate.textContent || tdPlate.innerText;
                    
                    if (textName.toUpperCase().indexOf(filter) > -1 || textPlate.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>

</body>
</html>
<?php $conn->close(); ?>