<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Check for POST data from Unity
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and retrieve data
    $passenger_name = $conn->real_escape_string($_POST['passenger_name']);
    // Note: passenger_count is passed as a string from Unity and treated as INT by MySQL
    $passenger_count = (int) $_POST['passenger_count'];
    $pickup_location = $conn->real_escape_string($_POST['pickup_location']);
    $destination_location = $conn->real_escape_string($_POST['destination_location']);

    // SQL to insert the new trip request
    $sql = "INSERT INTO trip_requests (passenger_name, passenger_count, pickup_location, destination_location) 
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    // The "siss" represents (string, integer, string, string) parameters
    $stmt->bind_param("siss", $passenger_name, $passenger_count, $pickup_location, $destination_location);

    if ($stmt->execute()) {
        $last_id = $conn->insert_id;
        // Success response, returning the trip_id
        echo json_encode([
            "status" => "success",
            "message" => "Trip recorded successfully.",
            "trip_id" => $last_id
        ]);
    } else {
        // Error response
        echo json_encode([
            "status" => "error",
            "message" => "Error executing query: " . $stmt->error
        ]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "No POST data received."]);
}

$conn->close();
?>