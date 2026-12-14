<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST["customer_name"] ?? "");
    $account_id = (int)($_POST["account_id"] ?? 0);
    $amount = (float)($_POST["amount"] ?? 0);

    if ($customer_name == "" || $account_id <= 0 || $amount <= 0) {
        die("Please enter valid information.");
    }

    $sql = "INSERT INTO withdrawals
            (customer_name, account_id, amount)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sid",
        $customer_name,
        $account_id,
        $amount
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Withdrawal Record Saved Successfully!</h2>";
        echo "<p>Customer: " . htmlspecialchars($customer_name) . "</p>";
        echo "<p>Amount: ETB " . htmlspecialchars((string)$amount) . "</p>";
        echo "<p>This is a demo record only.</p>";
        echo "<a href='withdrawal.html'>New Withdrawal</a><br><br>";
        echo "<a href='bank.html'>Back to Banking Services</a>";
    } else {
        echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: withdrawal.html");
    exit;
}
?>