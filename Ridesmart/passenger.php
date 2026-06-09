<?php 
session_start();  

// Mock admin login
if (!isset($_SESSION['is_admin'])) {
    $_SESSION['is_admin'] = true;
}

// Mock passengers with proper bookings structure
if (!isset($_SESSION['passengers'])) {
    $_SESSION['passengers'] = [
        [
            'first_name' => 'Jane',
            'middle_name' => 'D.',
            'last_name' => 'Doe',
            'username' => 'janedoe123',
            'phone' => '09171234567',
            'email' => 'jane@example.com',
            'gender' => 'Female',
            'age' => 28,
            'bookings' => [
                [
                    'booking_id' => 'B001',
                    'pickup' => 'Barangay A',
                    'dropoff' => 'Barangay B',
                    'datetime' => '2025-09-08 09:00',
                    'driver_name' => 'Mark T. Reyes',
                    'plate_number' => 'TRI1234',
                    'status' => 'Confirmed',
                    'payment' => 'PHP 150',
                    'trip_history' => ['Ride 1', 'Ride 2'],
                    'feedback' => 'Very polite driver.',
                    'system_tracking' => [
                        'booking_made' => '2025-09-07 08:30',
                        'driver_accepted' => '2025-09-07 08:45',
                        'distance_travelled' => '12 km'
                    ]
                ]
            ]
        ],
        [
            'first_name' => 'Alex',
            'middle_name' => 'M.',
            'last_name' => 'Santos',
            'username' => 'alexsantos',
            'phone' => '09181234567',
            'email' => 'alex@example.com',
            'gender' => 'Male',
            'age' => 32,
            'bookings' => [
                [
                    'booking_id' => 'B002',
                    'pickup' => 'Barangay C',
                    'dropoff' => 'Barangay D',
                    'datetime' => '2025-09-09 14:30',
                    'driver_name' => 'Leo B. Garcia',
                    'plate_number' => 'TRI5678',
                    'status' => 'Pending',
                    'payment' => 'PHP 200',
                    'trip_history' => ['Ride 3'],
                    'feedback' => 'Driver was okay.',
                    'system_tracking' => [
                        'booking_made' => '2025-09-08 10:00',
                        'driver_accepted' => '2025-09-08 10:15',
                        'distance_travelled' => '8 km'
                    ]
                ]
            ]
        ]
    ];
}

$passengers = $_SESSION['passengers'];
$currentPage = basename($_SERVER['PHP_SELF']);
?> 

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Passenger Management</title>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<style>
body { font-family: 'Inter', sans-serif; background:#f4f6f8; margin:0; padding:0; }
.dashboard { display:flex; min-height:100vh; }
.sidebar { background-color:#fffc00; width:280px; padding:40px 20px; border-top-right-radius:40px; border-bottom-right-radius:40px; display:flex; flex-direction:column; }
.sidebar h1 { text-align:center; font-weight:bold; font-size:1.8rem; color:#111; margin-bottom:30px; }
.menu { display:flex; flex-direction:column; gap:15px; flex:1; }
.menu a { display:flex; align-items:center; gap:10px; padding:10px 15px; text-decoration:none; color:#111; border-radius:8px; cursor:pointer; transition:0.3s; }
.menu a.active, .menu a:hover { background:#fff700; font-weight:600; }
.material-icons { font-size:24px; }
.menu-bottom { margin-top:auto; display:flex; flex-direction:column; gap:10px; }
.main-content { flex:1; padding:40px; overflow-y:auto; }
h1 { text-align:center; margin-bottom:25px; color:#2c3e50; }
.card { background:#fff; border-radius:10px; margin-bottom:15px; box-shadow:0 1px 5px rgba(0,0,0,0.1); overflow:hidden; }
.card-header { display:flex; justify-content:space-between; align-items:center; padding:15px 20px; cursor:pointer; background:#e0e0e0; transition:background 0.3s; }
.card-header:hover { background:#dcdcdc; }
.card-body { display:none; padding:15px 20px; border-top:1px solid #ddd; font-size:14px; }
.section-toggle { cursor:pointer; color:#007bff; text-decoration:underline; margin-bottom:10px; display:inline-block; }
.section-body { display:none; padding:10px 15px; background:#f9f9f9; border-radius:8px; border:1px solid #ddd; margin-bottom:10px; }
.section-body h4 { margin-bottom:8px; color:#2c3e50; }
.button { background:#007bff; color:#fff; padding:5px 10px; border:none; border-radius:4px; cursor:pointer; text-decoration:none; }
.button:hover { background:#0056b3; }
</style>
<script>
function toggleCardBody(index){
    const body = document.getElementById('card-body-' + index);
    body.style.display = body.style.display === 'block' ? 'none' : 'block';
}
function toggleSection(index, section){
    const body = document.getElementById('section-' + index + '-' + section);
    body.style.display = body.style.display === 'block' ? 'none' : 'block';
}
</script>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <h1><?= isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin' ?></h1>
        <nav class="menu">
            <a href="passenger.php" class="<?= $currentPage=='passenger.php'?'active':'' ?>"><span class="material-icons">groups</span> Passengers</a>
            <a href="setting.php"><span class="material-icons">settings</span> Settings</a>
        </nav>

        <!-- Back + Logout pinned at bottom -->
        <div class="menu-bottom">
            <a href="javascript:history.back()"><span class="material-icons">arrow_back</span> Back</a>
            <a href="logout.php"><span class="material-icons">logout</span> Logout</a>
        </div>
    </aside>

    <div class="main-content">
        <h1>Passenger Management</h1>

        <?php foreach($passengers as $index => $p): ?>
        <div class="card">
            <div class="card-header">
                <div><?= htmlspecialchars($p['first_name'].' '.$p['middle_name'].' '.$p['last_name']) ?></div>
                <div><a class="button" onclick="toggleCardBody(<?= $index ?>)">View</a></div>
            </div>
            <div class="card-body" id="card-body-<?= $index ?>">

                <!-- 1. Basic Passenger Information -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'basic')">Basic Passenger Information ▼</span>
                <div class="section-body" id="section-<?= $index ?>-basic">
                    <p><strong>Full Name:</strong> <?= htmlspecialchars($p['first_name'].' '.$p['middle_name'].' '.$p['last_name']) ?></p>
                    <p><strong>Contact Number:</strong> <?= htmlspecialchars($p['phone']) ?></p>
                    <p><strong>Email Address:</strong> <?= htmlspecialchars($p['email']) ?></p>
                    <p><strong>Gender:</strong> <?= htmlspecialchars($p['gender']) ?></p>
                    <p><strong>Age:</strong> <?= htmlspecialchars($p['age']) ?></p>
                </div>

                <!-- 2. Booking Details -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'booking')">Booking Details ▼</span>
                <div class="section-body" id="section-<?= $index ?>-booking">
                    <?php foreach($p['bookings'] as $b): ?>
                        <p><strong>Booking ID:</strong> <?= htmlspecialchars($b['booking_id']) ?></p>
                        <p><strong>Pickup:</strong> <?= htmlspecialchars($b['pickup']) ?></p>
                        <p><strong>Dropoff:</strong> <?= htmlspecialchars($b['dropoff']) ?></p>
                        <p><strong>Date & Time:</strong> <?= htmlspecialchars($b['datetime']) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- 3. Driver Assignment Info -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'driver')">Driver Assignment Info ▼</span>
                <div class="section-body" id="section-<?= $index ?>-driver">
                    <?php foreach($p['bookings'] as $b): ?>
                        <p><strong>Driver Name:</strong> <?= htmlspecialchars($b['driver_name']) ?></p>
                        <p><strong>Plate Number:</strong> <?= htmlspecialchars($b['plate_number']) ?></p>
                        <p><strong>Booking Status:</strong> <?= htmlspecialchars($b['status']) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- 4. Payment Information -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'payment')">Payment Information ▼</span>
                <div class="section-body" id="section-<?= $index ?>-payment">
                    <?php foreach($p['bookings'] as $b): ?>
                        <p><strong>Amount Paid:</strong> <?= htmlspecialchars($b['payment']) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- 5. Trip History -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'trip')">Trip History ▼</span>
                <div class="section-body" id="section-<?= $index ?>-trip">
                    <?php foreach($p['bookings'] as $b): ?>
                        <p><?= htmlspecialchars(implode(', ', $b['trip_history'])) ?></p>
                    <?php endforeach; ?>
                </div>

                <!-- 6. Feedback & System Tracking Info -->
                <span class="section-toggle" onclick="toggleSection(<?= $index ?>,'feedback')">Feedback & System Tracking Info ▼</span>
                <div class="section-body" id="section-<?= $index ?>-feedback">
                    <?php foreach($p['bookings'] as $b): ?>
                        <p><strong>Feedback / Report:</strong> <?= htmlspecialchars($b['feedback']) ?></p>
                        <p><strong>Booking Made:</strong> <?= htmlspecialchars($b['system_tracking']['booking_made']) ?></p>
                        <p><strong>Driver Accepted:</strong> <?= htmlspecialchars($b['system_tracking']['driver_accepted']) ?></p>
                        <p><strong>Distance Travelled:</strong> <?= htmlspecialchars($b['system_tracking']['distance_travelled']) ?></p>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>
</body>
</html>
