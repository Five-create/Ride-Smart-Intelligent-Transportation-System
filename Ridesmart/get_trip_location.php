<?php
header('Content-Type: application/json');

$conn = new mysqli(
    "sql113.infinityfree.com",
    "if0_40809752",
    "lLNaVIXRl3dvYc",
    "if0_40809752_tricycles_db"
);

$trip_id = $_POST['trip_id'] ?? 0;
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if (!$trip_id || !$lat || !$lng) {
    echo json_encode(["success" => false, "message" => "Missing data"]);
    exit;
}

$stmt = $conn->prepare(
    "UPDATE trip_requests SET passenger_lat=?, passenger_lng=? WHERE trip_id=?"
);
$stmt->bind_param("ddi", $lat, $lng, $trip_id);
$stmt->execute();

echo json_encode(["success" => true]);
