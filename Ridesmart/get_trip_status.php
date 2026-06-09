<?php
// get_trip_status.php (Safe & Standardized)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["status" => "db_error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trip_id = (int) $_POST['trip_id'];

    if ($trip_id > 0) {
        $sql = "SELECT 
                    tr.status, 
                    d.first_name, 
                    d.middle_name, 
                    d.last_name, 
                    d.plate_number
                FROM trip_requests tr
                LEFT JOIN drivers d ON tr.driver_username = d.username
                WHERE tr.trip_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $trip_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Standardization: Force status to UPPERCASE for Unity
            $currentStatus = strtoupper($row['status']);
            $fullName = trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']);

            $response = [
                "status" => $currentStatus, // Sending back 'ACCEPTED' or 'ONRIDE'
                "message" => "Trip status: " . $currentStatus
            ];

            // FIX: Allow driver details to show for both ACCEPTED and ONRIDE states
            if ($currentStatus === 'ACCEPTED' || $currentStatus === 'ONRIDE') {
                $response['driver_full_name'] = !empty($fullName) ? $fullName : "Driver Found";
                $response['driver_plate_number'] = $row['plate_number'] ?? "---";
            }

            echo json_encode($response);
        } else {
            echo json_encode(["status" => "NOT_FOUND", "message" => "Trip ID not found."]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid Trip ID."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No POST data received."]);
}

$conn->close();
?>