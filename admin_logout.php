<?php
session_start();

// Remove admin session
unset($_SESSION["admin_logged_in"]);

// Destroy session
session_destroy();

// Redirect to admin login
header("Location: admin_login.php");
exit();
?>