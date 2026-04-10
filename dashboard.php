<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: Login_Register_Page.html");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<a href="dashboard.html"></a>

</body>
</html>