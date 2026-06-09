<?php
session_start();

/* ===============================
   CACHE & SECURITY
   =============================== */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* ===============================
   TEMPORARY: DISABLE ADMIN LOGIN CHECK
   =============================== */
/*
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}
*/

/* ===============================
   DATABASE CONNECTION
   =============================== */
$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* ===============================
   HANDLE STATUS UPDATE
   =============================== */
if (isset($_POST['action'], $_POST['complaint_id']) && is_numeric($_POST['complaint_id'])) {
    $complaint_id = (int) $_POST['complaint_id'];
    $action = strtolower($_POST['action']);
    $status = '';

    if ($action === 'resolve') {
        $status = 'resolved';
    }

    if ($action === 'reject') {
        $status = 'rejected';
    }

    if ($status !== '') {
        $stmt = $conn->prepare(
            "UPDATE passenger_complaints 
             SET status = ? 
             WHERE id = ? AND status = 'pending'
             LIMIT 1"
        );
        $stmt->bind_param("si", $status, $complaint_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: tricycle.php");
    exit();
}

/* ===============================
   DELETE ALL COMPLAINTS
   =============================== */
if (isset($_POST['delete_all'])) {
    $conn->query("DELETE FROM passenger_complaints");
    header("Location: tricycle.php");
    exit();
}

/* ===============================
   FETCH COMPLAINTS
   =============================== */
$sql = "SELECT id, date_issued, complainant, appellant, complaint, status
        FROM passenger_complaints
        ORDER BY date_issued DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Passenger Complaints | Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --royal-blue: #24368E;
            --vibrant-yellow: #FFF200;
            --teal: #4CB08C;
            --sky-blue: #52BDEC;
            --slate-gray: #6F7170;
            --white: #FFFFFF;
            --black: #000000;
            --bg-body: #F0F2F5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-body);
            color: var(--black);
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: var(--royal-blue);
            color: var(--white);
            height: 100vh;
            position: fixed;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 30px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
            font-weight: bold;
            font-size: 20px;
        }

        .admin-info .name {
            font-weight: 700;
        }

        .admin-info .role {
            font-size: 11px;
            color: var(--sky-blue);
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        .menu-label {
            padding: 10px 25px;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.4);
            text-transform: uppercase;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 25px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
        }

        .dropdown-menu {
            max-height: 0;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.2);
            transition: max-height 0.4s ease;
        }

        .dropdown:hover .dropdown-menu {
            max-height: 200px;
        }

        .dropdown-menu a {
            padding: 12px 60px;
            display: block;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 13px;
        }

        .dropdown-menu a:hover,
        .dropdown-menu a.active-link {
            color: var(--vibrant-yellow);
        }

        .arrow {
            margin-left: auto;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            display: flex;
            gap: 10px;
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 600;
        }

        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: 100%;
        }

        h1 {
            color: var(--royal-blue);
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--slate-gray);
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status.pending {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status.resolved {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status.rejected {
            background: #ffebee;
            color: #c62828;
        }

        .action-btn {
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            color: white;
            cursor: pointer;
        }

        .resolve {
            background: var(--teal);
        }

        .reject {
            background: #f44336;
        }

        .completed-text {
            font-weight: 600;
            color: var(--slate-gray);
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="admin-avatar"><?= substr($_SESSION['admin_username'] ?? 'A', 0, 1) ?></div>
            <div class="admin-info">
                <span class="name"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
                <span class="role">System Administrator</span>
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
                    <span class="material-icons arrow">expand_more</span>
                </div>
                <div class="dropdown-menu">
                    <a href="drivers.php">Driver Registration</a>
                    <a href="drivers_list.php">Manage Drivers</a>
                </div>
            </div>

            <div class="dropdown">
                <div class="nav-item">
                    <span class="material-icons">people</span>Passengers
                    <span class="material-icons arrow">expand_more</span>
                </div>
                <div class="dropdown-menu">
                    <a href="passenger_info.php">Passenger Information</a>
                    <a href="tricycle.php" class="active-link">Passenger Complaints</a>
                </div>
            </div>

            <a href="passenger_booking.php" class="nav-item">
                <span class="material-icons">confirmation_number</span>Bookings
            </a>

            <a href="routes.php" class="nav-item">
                <span class="material-icons">map</span>Live Tracking
            </a>

            <div class="menu-label" style="margin-top:20px;">Management</div>

            <a href="setting.php" class="nav-item">
                <span class="material-icons">settings</span>Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="index.php" class="logout-btn">
                <span class="material-icons">logout</span>Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <h1>Passenger Complaints</h1>

        <div class="card">
            <form method="POST" onsubmit="return confirm('Are you sure you want to delete all complaints?');"
                style="margin-bottom:15px; text-align:right;">
                <button name="delete_all" class="action-btn reject">Clear All</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Complainant</th>
                        <th>Appellant</th>
                        <th>Complaint</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('M d, Y', strtotime($row['date_issued'])) ?></td>
                                <td><?= htmlspecialchars($row['complainant']) ?></td>
                                <td><?= htmlspecialchars($row['appellant']) ?></td>
                                <td><?= htmlspecialchars(mb_strimwidth($row['complaint'], 0, 45, '...')) ?></td>
                                <td><span class="status <?= $row['status'] ?>"><?= strtoupper($row['status']) ?></span></td>
                                <td>
                                    <?php if ($row['status'] === 'pending'): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="action" value="resolve">
                                            <button class="action-btn resolve">✔</button>
                                        </form>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button class="action-btn reject">✖</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="completed-text">
                                            Completed (<?= ucfirst($row['status']) ?>)
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center;color:#999;">No complaints found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>

<?php $conn->close(); ?>