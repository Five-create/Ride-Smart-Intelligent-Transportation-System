<?php
// Database connection file for your tricycles_db

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tricycles_db"; // make sure this matches your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>