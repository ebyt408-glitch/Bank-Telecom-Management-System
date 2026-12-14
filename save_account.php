<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $account_type = $_POST['account_type'];
    $initial_deposit = $_POST['initial_deposit'];

    $sql = "INSERT INTO bank_accounts
    (customer_name, email, phone, account_type, initial_deposit)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssd",
        $customer_name,
        $email,
        $phone,
        $account_type,
        $initial_deposit
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>Bank Account Created Successfully!</h2>";
        echo "<p>Customer: " . htmlspecialchars($customer_name) . "</p>";
        echo "<p>Account Type: " . htmlspecialchars($account_type) . "</p>";
        echo "<p>Initial Deposit: ETB " . htmlspecialchars($initial_deposit) . "</p>";
        echo "<a href='account.html'>Register Another Account</a>";
        echo "<br><br><a href='bank.html'>Back to Banking</a>";

    } else {
        echo "Error: Account could not be created.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>