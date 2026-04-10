<?php

$conn = new mysqli("localhost","root","","genz_kids_learning");

$password = $_POST['password'];
$token = $_POST['token'];

$sql = "UPDATE user SET password='$password', reset_token='' WHERE reset_token='$token'";

if($conn->query($sql)){
    echo "Password Updated Successfully";
}
else{
    echo "Error";
}

?>