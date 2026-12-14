<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $service_type = $_POST['service_type'];

    // Check password confirmation
    if ($password !== $confirm_password) {
        die("Passwords do not match. Please go back and try again.");
    }

    // Check existing email
    $check = mysqli_prepare($conn, 
        "SELECT id FROM users WHERE email = ?");

    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        die("This email is already registered.");
    }

    // Secure password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert user
    $sql = "INSERT INTO users
        (full_name, email, phone, password, service_type)
        VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $service_type
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Registration successful!";
        echo "<br><a href='login.html'>Go to Login</a>";
    } else {
        echo "Registration failed. Please try again.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>