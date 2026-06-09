<?php
// driver_login_api.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // dev only
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = new mysqli("localhost", "root", "", "tricycles_db");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'DB connection error']);
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Missing username or password']);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, password_hash, first_name, last_name, plate_number, color FROM drivers WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    $stmt->close();
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();
$hash = $row['password_hash'];

// verify
if (password_verify($password, $hash)) {
    // mark online + update last_seen
    $update = $conn->prepare("UPDATE drivers SET is_online = 1, last_seen = NOW() WHERE id = ?");
    $update->bind_param("i", $row['id']);
    $update->execute();
    $update->close();

    $driver = [
        'id' => (int) $row['id'],
        'username' => $row['username'],
        'first_name' => $row['first_name'],
        'last_name' => $row['last_name'],
        'plate_number' => $row['plate_number'],
        'color' => $row['color']
    ];
    echo json_encode(['success' => true, 'message' => 'Login successful', 'driver' => $driver]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}

$stmt->close();
$conn->close();
