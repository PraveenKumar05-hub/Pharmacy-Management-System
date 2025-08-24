<?php
session_start();
include 'config.php';

// Check if the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch total medicines
$total_medicines = $conn->query("SELECT COUNT(*) AS total FROM medicines")->fetch_assoc()['total'];

// Fetch low stock medicines (less than 10)
$low_stock_medicines = $conn->query("SELECT COUNT(*) AS low_stock FROM medicines WHERE stock < 10")->fetch_assoc()['low_stock'];

// Fetch expired medicines
$expired_medicines = $conn->query("SELECT COUNT(*) AS expired FROM medicines WHERE expiry_date < CURDATE()")->fetch_assoc()['expired'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports - Pharmacy Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        .report-box {
            padding: 20px;
            margin: 10px;
            border-radius: 5px;
            font-size: 20px;
            color: white;
        }
        .total {
            background: #007bff;
        }
        .low-stock {
            background: #ffcc00;
        }
        .expired {
            background: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Reports</h2>

    <div class="report-box total">
        <h3>Total Medicines</h3>
        <p><?php echo $total_medicines; ?></p>
    </div>

    <div class="report-box low-stock">
        <h3>Low Stock Medicines (&lt;10)</h3>
        <p><?php echo $low_stock_medicines; ?></p>
    </div>

    <div class="report-box expired">
        <h3>Expired Medicines</h3>
        <p><?php echo $expired_medicines; ?></p>
    </div>
</div>

</body>
</html>
