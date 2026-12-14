<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Card Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #123b65;
            color: white;
            text-align: center;
            padding: 22px;
        }

        .container {
            width: 90%;
            max-width: 500px;
            margin: 35px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #123b65;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #123b65;
            color: white;
            padding: 13px;
            border: none;
            border-radius: 5px;
            margin-top: 22px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #d49b24;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #123b65;
        }
    </style>
</head>

<body>

<header>
    <h1>Bank & Telecom Management System</h1>
    <p>SIM Card Registration</p>
</header>

<div class="container">

    <h2>Register SIM Card</h2>

    <form action="save_sim.php" method="POST">

        <label>Customer Name</label>
        <input type="text" name="customer_name"
               placeholder="Enter customer name" required>

        <label>Phone Number</label>
        <input type="tel" name="phone_number"
               placeholder="Enter sample phone number" required>

        <label>SIM Type</label>
        <select name="sim_type" required>
            <option value="">Select SIM Type</option>
            <option value="Prepaid">Prepaid</option>
            <option value="Postpaid">Postpaid</option>
        </select>

        <button type="submit">Register SIM</button>

    </form>

    <a class="back" href="telecom.html">Back to Telecom Services</a>

</div>

</body>
</html>