<?php
session_start();
include 'config.php';

// Check if the user is an admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch total sales count
$total_sales = $conn->query("SELECT COUNT(*) AS total FROM sales")->fetch_assoc()['total'];

// Fetch total revenue
$total_revenue = $conn->query("SELECT SUM(total_price) AS revenue FROM sales")->fetch_assoc()['revenue'];

// Fetch top-selling medicines
$top_selling = $conn->query("
    SELECT m.name, SUM(s.quantity) AS sold_quantity 
    FROM sales s 
    JOIN medicines m ON s.medicine_id = m.id 
    GROUP BY s.medicine_id 
    ORDER BY sold_quantity DESC 
    LIMIT 5
");

// Fetch sales in the last 7 days
$last_week_sales = $conn->query("
    SELECT DATE(sale_date) AS sale_day, COUNT(*) AS daily_sales 
    FROM sales 
    WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
    GROUP BY sale_day
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - Pharmacy Management</title>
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
        .total-sales {
            background: #007bff;
        }
        .total-revenue {
            background: #28a745;
        }
        .top-selling {
            background: #ffcc00;
            color: black;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Sales Report</h2>

    <div class="report-box total-sales">
        <h3>Total Sales</h3>
        <p><?php echo $total_sales; ?></p>
    </div>

    <div class="report-box total-revenue">
        <h3>Total Revenue</h3>
        <p>₹<?php echo number_format($total_revenue, 2); ?></p>
    </div>

    <div class="report-box top-selling">
        <h3>Top Selling Medicines</h3>
        <ul>
            <?php while ($row = $top_selling->fetch_assoc()): ?>
                <li><?php echo $row['name']; ?> - Sold: <?php echo $row['sold_quantity']; ?></li>
            <?php endwhile; ?>
        </ul>
    </div>

    <h3>Sales in Last 7 Days</h3>
    <table border="1" cellspacing="0" cellpadding="5" style="margin: auto;">
        <tr>
            <th>Date</th>
            <th>Sales Count</th>
        </tr>
        <?php while ($row = $last_week_sales->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['sale_day']; ?></td>
                <td><?php echo $row['daily_sales']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
