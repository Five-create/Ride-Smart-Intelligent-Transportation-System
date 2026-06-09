<?php
session_start();

$conn = new mysqli(
    "localhost",
    "u438683213_ridesmart_app",
    "RideSmart12345",
    "u438683213_ridesmart"
);
// Prevent browser from caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Replace with your actual admin password
$admin_password = "admin123";

// Get password from POST safely
$input_password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

// Verify and redirect
if (is_string($input_password) && $input_password === $admin_password) {
    $_SESSION['is_admin'] = true;

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);

    header("Location: dashboard.php");
    exit();
} else {
    // Clear session if exists
    session_unset();
    session_destroy();

    // Redirect back to login with error
    header("Location: index.php?error=incorrect");
    exit();
}
?>
}