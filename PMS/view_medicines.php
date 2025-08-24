<?php
session_start();
include 'config.php';

// Check if the user is a customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

// Fetch medicines
$result = $conn->query("SELECT name, price, stock, expiry_date, manufacturer FROM medicines WHERE stock > 0 ORDER BY name ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Medicines - Customer Dashboard</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Available Medicines</h2>

    <table>
        <tr>
            <th>Medicine Name</th>
            <th>Price (₹)</th>
            <th>Stock</th>
            <th>Expiry Date</th>
            <th>Manufacturer</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo $row['stock']; ?></td>
                <td><?php echo date("d-m-Y", strtotime($row['expiry_date'])); ?></td>
                <td><?php echo $row['manufacturer']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
