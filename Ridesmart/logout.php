<?php
$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);
require_once "db_connect.php"; // or your existing DB connection

if (!isset($_POST['driver_id'])) {
    echo "Missing driver_id";
    exit;
}

$driver_id = intval($_POST['driver_id']);

$sql = "UPDATE drivers 
        SET is_online = 0,
            online = 0,
            last_seen = NOW()
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $driver_id);

if ($stmt->execute()) {
    echo "Logout successful";
} else {
    echo "Logout failed";
}

$stmt->close();
$conn->close();
?>