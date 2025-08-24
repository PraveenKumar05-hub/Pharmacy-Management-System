<?php
session_start();
include 'config.php';

// Check if the user is logged in as pharmacist or admin
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['pharmacist', 'admin'])) {
    header("Location: ../login.php");
    exit();
}

$role = $_SESSION['role'];

// Fetch orders (for pharmacists: only pending/shipped; for admins: all orders)
$query = ($role == 'admin') ? "SELECT * FROM orders ORDER BY order_date DESC" : 
    "SELECT * FROM orders WHERE status IN ('Pending', 'Shipped') ORDER BY order_date DESC";

$orders = $conn->query($query);

// Handle Order Status Update
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Update the order status
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");

    // If the order is marked as delivered, update the sales report
    if ($new_status == "Delivered") {
        $order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
        $medicine_id = $order['medicine_id'];
        $quantity = $order['quantity'];
        $total_price = $order['total_price'];
        $order_date = $order['order_date'];

        // Insert into sales report table
        $conn->query("INSERT INTO sales (medicine_id, quantity, total_price, sale_date) 
                      VALUES ($medicine_id, $quantity, $total_price, '$order_date')");
    }

    echo "<script>alert('Order status updated successfully!'); window.location.href='process_orders.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Orders - <?php echo ucfirst($role); ?> Dashboard</title>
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
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        select, button {
            padding: 5px;
            font-size: 14px;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><?php echo ucfirst($role); ?> - Process Orders</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer ID</th>
            <th>Medicine ID</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $orders->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['customer_id']; ?></td>
                <td><?php echo $row['medicine_id']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>₹<?php echo number_format($row['total_price'], 2); ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo date("d-m-Y H:i", strtotime($row['order_date'])); ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status">
                            <option value="Shipped" <?php if ($row['status'] == 'Shipped') echo "selected"; ?>>Shipped</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
