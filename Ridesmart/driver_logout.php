<?php
// driver_logout.php
header('Content-Type: application/json');

// Check if driver_id is provided
if (!isset($_POST['driver_id'])) {
    echo json_encode(['success' => false, 'message' => 'driver_id missing']);
    exit();
}

$driver_id = (int) $_POST['driver_id'];

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}

// Update driver to offline
$stmt = $conn->prepare("UPDATE drivers SET is_online = 0, last_seen = NOW() WHERE id = ?");
$stmt->bind_param("i", $driver_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Driver logged out successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update driver']);
}

$stmt->close();
$conn->close();
?>
<?php
// driver_logout.php
header('Content-Type: application/json');

// Check if driver_id is provided
if (!isset($_POST['driver_id'])) {
    echo json_encode(['success' => false, 'message' => 'driver_id missing']);
    exit();
}

$driver_id = (int) $_POST['driver_id'];

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB connection failed']);
    exit();
}

// Update driver to offline
$stmt = $conn->prepare("UPDATE drivers SET is_online = 0, last_seen = NOW() WHERE id = ?");
$stmt->bind_param("i", $driver_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Driver logged out successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update driver']);
}

$stmt->close();
$conn->close();
?>