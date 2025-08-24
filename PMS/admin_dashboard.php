<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied! <a href='login.php'>Login</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 2px 2px 10px rgba(0,0,0,0.1); }
        a { display: block; margin: 10px; padding: 10px; text-decoration: none; background: #007bff; color: white; border-radius: 5px; }
        .logout { background: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, Admin!</p>
    <a href="manage_medicines.php">Manage Medicines</a>
    <a href="view_reports.php">View Reports</a>
    <a href="sales_report.php">View Sales Report</a>
    <a href="process_orders.php">Process Orders</a>
    <a href="view_orders.php">View Orders</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
