<?php
session_start();
session_destroy();

header("Location: Login_Register_Page.html");
exit();
?>