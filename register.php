<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        echo "All fields required!";
        exit();
    }

    // 🔴 CHECK EMAIL EXISTS
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {
        echo "Email already registered!";
        exit();
    }

    // insert
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (name, email, password)
            VALUES ('$name', '$email', '$hashed')";

    if ($conn->query($sql)) {
        echo "Registered Successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>