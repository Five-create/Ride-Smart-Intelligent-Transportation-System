<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // dev only
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = new mysqli("localhost", "root", "", "tricycles_db");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB error']);
    exit;
}

$driver_id = isset($_POST['driver_id']) ? intval($_POST['driver_id']) : 0;
if ($driver_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Missing driver_id']);
    exit;
}

$stmt = $conn->prepare("UPDATE drivers SET is_online = 1, last_seen = NOW() WHERE id = ?");
$stmt->bind_param("i", $driver_id);
$ok = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(['success' => (bool) $ok]);
