<?php
// ✅ Connect to same DB as admin panel
$conn = new mysqli("localhost", "root", "", "tricycles_db");

if ($conn->connect_error) {
  die("Connection Failed: " . $conn->connect_error);
}

// ✅ Get POST values
$complaint = isset($_POST['complaint']) ? trim($_POST['complaint']) : "";
$appellant = isset($_POST['appellant']) ? trim($_POST['appellant']) : "";
$complainant = isset($_POST['complainant']) ? trim($_POST['complainant']) : "";

// ✅ Prevent empty submissions
if ($complaint === "" || $appellant === "" || $complainant === "") {
  echo "Error: Fields cannot be empty";
  exit;
}

// ✅ Default Status & Timestamp
$status = "Pending";

// ✅ Insert Into SAME Table Used By Admin
$stmt = $conn->prepare("
    INSERT INTO passenger_complaints 
    (complainant, appellant, complaint, status)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("ssss", $complainant, $appellant, $complaint, $status);

if ($stmt->execute()) {
  echo "Success";
} else {
  echo "Database Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>