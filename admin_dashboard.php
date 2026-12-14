<?php
session_start();
include "db.php";

// Demo admin session check
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

// Count records from database
function getCount($conn, $table) {
    $allowed = [
        "users",
        "bank_accounts",
        "sim_cards",
        "deposits",
        "withdrawals",
        "mobile_recharges"
    ];

    if (!in_array($table, $allowed)) {
        return 0;
    }

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row["total"];
    }

    return 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        header {
            background: #102a43;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .container {
            padding: 25px;
        }

        h2 {
            margin-bottom: 20px;
            color: #102a43;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px #00000015;
        }

        .card h3 {
            color: #526579;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #087e8b;
        }

        .links {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .links a {
            background: #087e8b;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 6px;
        }

        .links a:hover {
            background: #102a43;
        }

        .logout {
            background: #c0392b !important;
        }
    </style>
</head>

<body>

<header>
    <h1>Bank & Telecom System</h1>
    <p>Administrator Dashboard</p>
</header>

<div class="container">

    <h2>Welcome, Admin!</h2>

    <div class="cards">

        <div class="card">
            <h3>Total Customers</h3>
            <p><?php echo getCount($conn, "users"); ?></p>
        </div>

        <div class="card">
            <h3>Bank Accounts</h3>
            <p><?php echo getCount($conn, "bank_accounts"); ?></p>
        </div>

        <div class="card">
            <h3>SIM Cards</h3>
            <p><?php echo getCount($conn, "sim_cards"); ?></p>
        </div>

        <div class="card">
            <h3>Deposits</h3>
            <p><?php echo getCount($conn, "deposits"); ?></p>
        </div>

        <div class="card">
            <h3>Withdrawals</h3>
            <p><?php echo getCount($conn, "withdrawals"); ?></p>
        </div>

        <div class="card">
            <h3>Mobile Recharges</h3>
            <p><?php echo getCount($conn, "mobile_recharges"); ?></p>
        </div>

    </div>

    <div class="links">
        <a href="view_accounts.php">View Accounts</a>
        <a href="view_sims.php">View SIM Cards</a>
        <a href="view_transactions.php">Transactions</a>
        <a href="admin_logout.php" class="logout">Logout</a>
    </div>

</div>

</body>
</html>