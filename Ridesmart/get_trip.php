<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "tricycles_db");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit();
}

$sql = "
SELECT trip_id, passenger_name, passenger_count,
       pickup_location, destination_location, date_time_requested
FROM trip_requests
WHERE status = 'PENDING'
ORDER BY date_time_requested DESC
LIMIT 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo json_encode([
        "status" => "trip_found",
        "trip_id" => (int) $row["trip_id"],
        "passenger_name" => $row["passenger_name"],
        "passenger_count" => $row["passenger_count"],
        "pickup" => $row["pickup_location"],
        "destination" => $row["destination_location"],
        "date_time_requested" => $row["date_time_requested"]
    ]);
} else {
    echo json_encode(["status" => "no_trip"]);
}

$conn->close();
