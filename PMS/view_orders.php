<?php
session_start();
include 'config.php';

// Check user role
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// SQL Query based on role
if ($role == 'customer') {
    $query = "SELECT o.id, m.name AS medicine_name, o.quantity, o.total_price, o.status, o.order_date 
              FROM orders o
              JOIN medicines m ON o.medicine_id = m.id
              WHERE o.customer_id = $user_id
              ORDER BY o.order_date DESC";
} elseif ($role == 'pharmacist') {
    $query = "SELECT o.id, o.customer_id, m.name AS medicine_name, o.quantity, o.total_price, o.status, o.order_date 
              FROM orders o
              JOIN medicines m ON o.medicine_id = m.id
              WHERE o.status IN ('Pending', 'Shipped')
              ORDER BY o.order_date DESC";
} else { // Admin View
    $query = "SELECT o.id, o.customer_id, m.name AS medicine_name, o.quantity, o.total_price, o.status, o.order_date 
              FROM orders o
              JOIN medicines m ON o.medicine_id = m.id
              ORDER BY o.order_date DESC";
}

$orders = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders - <?php echo ucfirst($role); ?> Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 90%;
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
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .status {
            font-weight: bold;
        }
        .Pending { color: orange; }
        .Shipped { color: blue; }
        .Delivered { color: green; }
        .Cancelled { color: red; }
    </style>
</head>
<body>

<div class="container">
    <h2>Orders</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <?php if ($role != 'customer'): ?><th>Customer ID</th><?php endif; ?>
            <th>Medicine</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>
        <?php while ($row = $orders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <?php if ($role != 'customer'): ?><td><?php echo $row['customer_id']; ?></td><?php endif; ?>
                <td><?php echo $row['medicine_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo number_format($row['total_price'], 2); ?></td>
                <td class="status <?php echo $row['status']; ?>"><?php echo $row['status']; ?></td>
                <td><?php echo date("d-m-Y H:i", strtotime($row['order_date'])); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
