<?php
// update_trip_status.php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$trip_id = $_POST['trip_id'] ?? null;
$status = $_POST['status'] ?? null;
$driver_username = $_POST['driver_username'] ?? null;

if (!$trip_id || !$status || !$driver_username) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Ensure the status is one of the ENUM values
$validStatuses = ['PENDING', 'ACCEPTED', 'ONRIDE', 'COMPLETED', 'CANCELLED'];
if (!in_array($status, $validStatuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

// Update trip status
$stmt = $conn->prepare("UPDATE trip_requests SET status = ?, driver_username = ? WHERE trip_id = ?");
$stmt->bind_param("ssi", $status, $driver_username, $trip_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Status updated']);
} else {
    echo json_encode(['success' => false, 'message' => $stmt->error]);
}

$stmt->close();
$conn->close();
?>