<?php
include "db.php";

$email = $_POST['email'];
$newpass = password_hash($_POST['password'], PASSWORD_BCRYPT);

$conn->query("UPDATE users SET password='$newpass' WHERE email='$email'");
$conn->query("DELETE FROM password_resets WHERE email='$email'");

echo "Password Updated";
?>