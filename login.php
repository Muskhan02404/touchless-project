<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            // ✅ store session
            $_SESSION['email'] = $email;

            // ✅ redirect to dashboard
            header("Location: dashboard.html");
            exit();

        } else {
            echo "Wrong Password";
        }

    } else {
        echo "User Not Found";
    }
}
?>