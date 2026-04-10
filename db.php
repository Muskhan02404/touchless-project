<?php
$conn = new mysqli("localhost", "root", "", "genzkids");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>