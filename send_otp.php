<?php
include "db.php";

$email = $_POST['email'];
$otp = rand(100000, 999999);

// check email exists
$check = $conn->query("SELECT * FROM users WHERE email='$email'");
if ($check->num_rows == 0) {
    echo "Email not registered";
    exit();
}

// store OTP
$conn->query("DELETE FROM password_resets WHERE email='$email'");

$sql = "INSERT INTO password_resets (email, otp, expiry_time)
VALUES ('$email', '$otp', NOW() + INTERVAL 5 MINUTE)";

$conn->query($sql);

// send OTP (we will connect frontend)
echo $otp;
?>