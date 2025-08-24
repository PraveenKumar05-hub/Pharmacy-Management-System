<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    die("Access denied! <a href='login.php'>Login</a>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 2px 2px 10px rgba(0,0,0,0.1); }
        a { display: block; margin: 10px; padding: 10px; text-decoration: none; background: #17a2b8; color: white; border-radius: 5px; }
        .logout { background: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Dashboard</h2>
    <p>Welcome, Customer!</p>
    <a href="view_medicines.php">View Medicines</a>
    <a href="place_order.php">Place an Order</a>
    <a href="view_orders.php">View My Orders</a>

    <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
