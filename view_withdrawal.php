<?php
include "db.php";

$sql = "SELECT * FROM withdrawals ORDER BY withdrawal_id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal History</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            margin: 0;
        }

        header {
            background: #123b65;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .container {
            width: 95%;
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            color: #123b65;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #123b65;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f5f9;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #123b65;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h1>Bank & Telecom Management System</h1>
    <p>Withdrawal History</p>
</header>

<div class="container">

    <h2>All Withdrawal Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Account ID</th>
            <th>Amount (ETB)</th>
            <th>Withdrawal Date</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['withdrawal_id']); ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['account_id']); ?></td>
            <td><?php echo htmlspecialchars($row['amount']); ?></td>
            <td><?php echo htmlspecialchars($row['withdrawal_date']); ?></td>
        </tr>
        <?php } ?>

    </table>

    <a href="bank.html">Back to Banking Services</a>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>