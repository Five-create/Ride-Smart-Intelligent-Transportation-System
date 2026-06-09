<?php
header('Content-Type: application/json');

$conn = new mysqli(
    "sql113.infinityfree.com",
    "if0_40809752",
    "lLNaVIXRl3dvYc",
    "if0_40809752_tricycles_db"
);

if ($conn->connect_error) {
    echo json_encode(["error" => "db_connect_failed"]);
    exit;
}

$trip_id = (int) ($_POST['trip_id'] ?? 0);
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if (!$trip_id || $lat === null || $lng === null) {
    echo json_encode(["error" => "missing_data"]);
    exit;
}

$sql = "
    INSERT INTO trip_locations (trip_id, driver_lat, driver_lng)
    VALUES ($trip_id, '$lat', '$lng')
    ON DUPLICATE KEY UPDATE
        driver_lat = '$lat',
        driver_lng = '$lng'
";

$conn->query($sql);
echo json_encode(["success" => true]);
