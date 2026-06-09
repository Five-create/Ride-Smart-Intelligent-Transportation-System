<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli(
    'localhost',
    'u438683213_ridesmart_app',
    'RideSmart12345',
    'u438683213_ridesmart'
);

if ($conn->connect_error) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}

$complainant = $_POST['complainant'] ?? '';
$appellant = $_POST['appellant'] ?? '';
$complaint = $_POST['complaint'] ?? '';

if ($complainant === '' || $appellant === '' || $complaint === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing parameters'
    ]);
    exit();
}

$stmt = $conn->prepare(
    'INSERT INTO passenger_complaints
    (complainant, appellant, complaint, status, date_issued)
    VALUES (?, ?, ?, "pending", NOW())'
);

if (!$stmt) {
    die(json_encode([
        'status' => 'error',
        'message' => 'Prepare failed: ' . $conn->error
    ]));
}

$stmt->bind_param('sss', $complainant, $appellant, $complaint);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Complaint submitted'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Execute failed: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>