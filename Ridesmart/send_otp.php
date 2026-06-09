<?php
$email = $_POST['email'];
$otp = $_POST['otp'];

$subject = "RideSmart Verification Code";
$message = "Your verification code is:\n\n$otp\n\nThis code expires in 2 minutes.";
$headers = "From: RideSmart <no-reply@ridesmart.kesug.com>";

mail($email, $subject, $message, $headers);
echo "OK";
