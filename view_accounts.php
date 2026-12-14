<?php
include "db.php";

$sql = "SELECT * FROM bank_accounts ORDER BY account_id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Bank Accounts</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            padding: 25px;
        }

        h2 {
            text-align: center;
            color: #123b65;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #123b65;
            color: white;
        }

        a {
            display: inline-block;
            margin: 15px 5px;
            color: #123b65;
        }
    </style>
</head>

<body>

<h2>Bank Account Records</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Customer Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Account Type</th>
        <th>Initial Deposit</th>
        <th>Date</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

        <tr>
            <td><?php echo htmlspecialchars($row['account_id']); ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['account_type']); ?></td>
            <td><?php echo htmlspecialchars($row['initial_deposit']); ?> ETB</td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="7">No bank accounts found.</td>
        </tr>

    <?php endif; ?>

</table>

<br>

<a href="account.html">Create New Account</a>
<a href="bank.html">Back to Banking</a>

</body>
</html>