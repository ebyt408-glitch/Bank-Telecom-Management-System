<?php

$host = "localhost";
$username = "root";
$password = "YOUR_DATABASE_PASSWORD";
$database = "bank_telecom_db";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database connection failed.");
}
?>