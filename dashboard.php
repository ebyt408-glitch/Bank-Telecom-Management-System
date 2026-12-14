<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BankTel Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        header {
            background: #071d35;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #087e8b;
            padding: 10px 16px;
            border-radius: 5px;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #071d35;
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #087e8b;
            margin-bottom: 12px;
        }

        .card p {
            color: #555;
            line-height: 1.5;
        }
    </style>
</head>

<body>

<header>
    <h2>BankTel Dashboard</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <p>You have successfully logged in to BankTel Management System.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Banking Services</h3>
            <p>Access banking services and account information.</p>
        </div>

        <div class="card">
            <h3>Telecom Services</h3>
            <p>Access telecom services and customer information.</p>
        </div>

        <div class="card">
            <h3>My Account</h3>
            <p>Manage your BankTel account.</p>
        </div>

    </div>

</div>

</body>
</html>