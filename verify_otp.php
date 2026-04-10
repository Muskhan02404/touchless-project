<?php
include "db.php";

$email = $_POST['email'];
$otp = $_POST['otp'];

$sql = "SELECT * FROM password_resets 
WHERE email='$email' 
AND otp='$otp' 
AND expiry_time > NOW()";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "success";
} else {
    echo "invalid";
}
?>