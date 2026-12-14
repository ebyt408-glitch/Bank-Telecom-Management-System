<?php
include "db.php";

$deposits = mysqli_query($conn, "
    SELECT deposit_id AS transaction_id,
           customer_name,
           account_id,
           amount,
           deposit_date AS transaction_date,
           'Deposit' AS transaction_type
    FROM deposits
");

$withdrawals = mysqli_query($conn, "
    SELECT withdrawal_id AS transaction_id,
           customer_name,
           account_id,
           amount,
           withdrawal_date AS transaction_date,
           'Withdrawal' AS transaction_type
    FROM withdrawals
");

$transactions = [];

while ($row = mysqli_fetch_assoc($deposits)) {
    $transactions[] = $row;
}

while ($row = mysqli_fetch_assoc($withdrawals)) {
    $transactions[] = $row;
}

usort($transactions, function($a, $b) {
    return strtotime($b['transaction_date']) -
           strtotime($a['transaction_date']);
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction History</title>
<style>
body {
    font-family: Arial;
    background: #f2f5f9;
    padding: 20px;
}
h2 {
    color: #123b65;
    text-align: center;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}
th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}
th {
    background: #123b65;
    color: white;
}
a {
    display: inline-block;
    margin-top: 20px;
    color: white;
    background: #123b65;
    padding: 10px 18px;
    text-decoration: none;
    border-radius: 5px;
}
</style>
</head>
<body>

<h2>Bank Transaction History</h2>

<table>
<tr>
    <th>ID</th>
    <th>Customer Name</th>
    <th>Account ID</th>
    <th>Amount (ETB)</th>
    <th>Transaction Type</th>
    <th>Date</th>
</tr>

<?php foreach ($transactions as $row) { ?>
<tr>
    <td><?php echo $row['transaction_id']; ?></td>
    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
    <td><?php echo $row['account_id']; ?></td>
    <td><?php echo number_format($row['amount'], 2); ?></td>
    <td><?php echo $row['transaction_type']; ?></td>
    <td><?php echo $row['transaction_date']; ?></td>
</tr>
<?php } ?>

</table>

<a href="bank.html">Back to Bank Dashboard</a>

</body>
</html>