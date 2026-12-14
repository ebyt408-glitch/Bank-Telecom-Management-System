<?php
include "db.php";

$sql = "SELECT * FROM sim_cards ORDER BY sim_id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View SIM Cards</title>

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

<h2>Registered SIM Cards</h2>

<table>
    <tr>
        <th>SIM ID</th>
        <th>Customer Name</th>
        <th>Phone Number</th>
        <th>SIM Type</th>
        <th>Registration Date</th>
    </tr>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

        <tr>
            <td><?php echo htmlspecialchars($row['sim_id']); ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
            <td><?php echo htmlspecialchars($row['sim_type']); ?></td>
            <td><?php echo htmlspecialchars($row['registration_date']); ?></td>
        </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="5">No SIM cards registered yet.</td>
        </tr>

    <?php endif; ?>

</table>

<br>

<a href="sim_register.html">Register New SIM</a>
<a href="telecom.html">Back to Telecom Services</a>

</body>
</html>