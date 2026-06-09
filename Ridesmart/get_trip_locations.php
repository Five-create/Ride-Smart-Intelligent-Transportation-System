<?php
header('Content-Type: application/json');

$conn = new mysqli(
    "sql113.infinityfree.com",
    "if0_40809752",
    "lLNaVIXRl3dvYc",
    "if0_40809752_tricycles_db"
);

$trip_id = $_GET['trip_id'] ?? 0;

$stmt = $conn->prepare(
    "SELECT passenger_lat, passenger_lng, driver_lat, driver_lng
     FROM trip_requests WHERE trip_id=?"
);
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode($result);
