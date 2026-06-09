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
   SETTINGS
   =============================== */
$limit = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;
$search = trim($_GET['search'] ?? '');

/* ===============================
   AJAX: DRIVER PROFILE
   =============================== */
if (isset($_GET['ajax']) && $_GET['ajax'] === 'profile') {
    $id = (int) $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc() ?: []);
    exit();
}

/* ===============================
   DELETE DRIVER
   =============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM drivers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: drivers_list.php");
    exit();
}

/* ===============================
   COUNT DRIVERS
   =============================== */
if ($search !== '') {
    $term = "%{$search}%";
    $count = $conn->prepare("
        SELECT COUNT(*) FROM drivers
        WHERE CONCAT(first_name,' ',middle_name,' ',last_name) LIKE ?
           OR username LIKE ?
           OR plate_number LIKE ?
    ");
    $count->bind_param("sss", $term, $term, $term);
} else {
    $count = $conn->prepare("SELECT COUNT(*) FROM drivers");
}
$count->execute();
$count->bind_result($totalRows);
$count->fetch();
$totalPages = max(1, ceil($totalRows / $limit));
$count->close();

/* ===============================
   FETCH DRIVERS
   =============================== */
if ($search !== '') {
    $term = "%{$search}%";
    $stmt = $conn->prepare("
        SELECT * FROM drivers
        WHERE CONCAT(first_name,' ',middle_name,' ',last_name) LIKE ?
           OR username LIKE ?
           OR plate_number LIKE ?
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("sssii", $term, $term, $term, $limit, $offset);
} else {
    $stmt = $conn->prepare("
        SELECT * FROM drivers
        ORDER BY id DESC
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Drivers</title>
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
        .main {
            margin-left: 280px;
            padding: 40px;
            width: 100%;
        }

        /* CENTERED TITLE */
        .page-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: var(--royal-blue);
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .05);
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

        th.actions,
        td.actions {
            text-align: center
        }

        /* STATUS */
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .online {
            background: #e8f5e9;
            color: #2e7d32
        }

        .offline {
            background: #ffebee;
            color: #c62828
        }

        /* ACTION BUTTONS */
        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0
        }

        .btn {
            padding: 6px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            color: white;
            text-decoration: none;
            min-width: 80px;
        }

        .btn.view {
            background: var(--royal-blue)
        }

        .btn.warning {
            background: #f9a825
        }

        .btn.danger {
            background: #f44336
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            gap: 6px;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a {
            padding: 6px 12px;
            border-radius: 6px;
            background: #eee;
            text-decoration: none;
            color: #111;
        }

        .pagination a.active {
            background: var(--royal-blue);
            color: white;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex
        }

        .modal-box {
            background: white;
            width: 420px;
            padding: 25px;
            border-radius: 14px;
            text-align: center;
        }

        .modal-box img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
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
            <a href="index.php" class="nav-item" style="color:#ff6b6b">
                <span class="material-icons">logout</span>Logout
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <h1 class="page-title">Manage Drivers</h1>

        <div class="card">

            <form method="GET" class="search-box">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search by name, username, or plate" oninput="this.form.submit()">
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Plate</th>
                        <th>Status</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <?php while ($d = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['first_name'] . ' ' . $d['last_name']) ?></td>
                            <td><?= htmlspecialchars($d['plate_number']) ?></td>
                            <td>
                                <span class="status <?= $d['online'] ? 'online' : 'offline' ?>">
                                    <?= $d['online'] ? 'Online' : 'Offline' ?>
                                </span>
                            </td>
                            <td class="actions">
                                <button class="btn view" onclick="viewDriver(<?= $d['id'] ?>)">View</button>
                                <a href="renew.php?id=<?= $d['id'] ?>" class="btn warning">Renew</a>
                                <form method="POST" onsubmit="return confirm('Delete this driver?');">
                                    <input type="hidden" name="delete_id" value="<?= $d['id'] ?>">
                                    <button class="btn danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>

            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= $i == $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>

        </div>
    </main>

    <!-- PROFILE MODAL -->
    <div class="modal" id="driverModal">
        <div class="modal-box">
            <img id="photo">
            <h3 id="name"></h3>
            <p id="username"></p>
            <p id="plate"></p>
            <p id="address"></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        function viewDriver(id) {
            fetch(`drivers_list.php?ajax=profile&id=${id}`)
                .then(r => r.json())
                .then(d => {
                    document.getElementById('photo').src =
                        d.profile_photo ? 'uploads/' + d.profile_photo : 'default-avatar.png';
                    document.getElementById('name').innerText =
                        d.first_name + ' ' + d.middle_name + ' ' + d.last_name;
                    document.getElementById('username').innerText = 'Username: ' + d.username;
                    document.getElementById('plate').innerText = 'Plate: ' + d.plate_number;
                    document.getElementById('address').innerText =
                        d.street + ', ' + d.brgy + ', ' + d.city;
                    document.getElementById('driverModal').classList.add('active');
                });
        }
        function closeModal() {
            document.getElementById('driverModal').classList.remove('active');
        }
    </script>

</body>

</html>

<?php $conn->close(); ?>