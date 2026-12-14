<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_name = trim($_POST['customer_name']);
    $phone_number = trim($_POST['phone_number']);
    $sim_type = $_POST['sim_type'];

    $sql = "INSERT INTO sim_cards
            (customer_name, phone_number, sim_type)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database Error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $customer_name,
        $phone_number,
        $sim_type
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>SIM Card Registered Successfully!</h2>";
        echo "<p>Customer: " . htmlspecialchars($customer_name) . "</p>";
        echo "<p>Phone: " . htmlspecialchars($phone_number) . "</p>";
        echo "<p>SIM Type: " . htmlspecialchars($sim_type) . "</p>";
        echo "<a href='sim_register.html'>Register Another SIM</a>";
        echo "<br><br>";
        echo "<a href='telecom.html'>Back to Telecom Services</a>";

    } else {
        echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    header("Location: sim_register.html");
    exit;
}
?>