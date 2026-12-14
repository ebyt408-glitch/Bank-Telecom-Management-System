<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST["customer_name"] ?? "");
    $phone_number = trim($_POST["phone_number"] ?? "");
    $amount = (float)($_POST["amount"] ?? 0);

    if ($customer_name == "" ||  $phone_number == "" || $amount <= 0) {
        die("Please enter valid information.");
    }

    $sql = "INSERT INTO mobile_recharges
            (customer_name, phone_number, amount)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssd",
        $customer_name,
        $phone_number,
        $amount
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Recharge Record Saved Successfully!</h2>";
        echo "<p>This is a demo record only.</p>";
        echo "<a href='recharge.html'>New Recharge</a>";
    } else {
        echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: recharge.html");
    exit;
}
?>