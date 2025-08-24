<?php
session_start();
include 'config.php';

// Check if the user is logged in as a customer
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

// Fetch available medicines
$medicines = $conn->query("SELECT id, name, price, stock FROM medicines WHERE stock > 0 ORDER BY name ASC");

// Handle Order Placement
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $medicine_id = $_POST['medicine_id'];
    $quantity = $_POST['quantity'];
    $customer_id = $_SESSION['user_id'];

    // Get medicine details
    $medicine = $conn->query("SELECT name, price, stock FROM medicines WHERE id = $medicine_id")->fetch_assoc();

    // Check stock availability
    if ($quantity > $medicine['stock']) {
        echo "<script>alert('Not enough stock available!');</script>";
    } else {
        $total_price = $medicine['price'] * $quantity;

        // Insert order into database
        $conn->query("INSERT INTO orders (customer_id, medicine_id, quantity, total_price, status) 
                      VALUES ($customer_id, $medicine_id, $quantity, $total_price, 'Pending')");

        // Reduce stock
        $conn->query("UPDATE medicines SET stock = stock - $quantity WHERE id = $medicine_id");

        echo "<script>alert('Order placed successfully!'); window.location.href='view_orders.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Pharmacy Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        select, input, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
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
    <h2>Place an Order</h2>
    <form method="POST">
        <label>Select Medicine:</label>
        <select name="medicine_id" required>
            <option value="">-- Select Medicine --</option>
            <?php while ($row = $medicines->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['name']; ?> - ₹<?php echo number_format($row['price'], 2); ?> (Stock: <?php echo $row['stock']; ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Enter Quantity:</label>
        <input type="number" name="quantity" min="1" required>

        <button type="submit">Place Order</button>
    </form>
</div>

</body>
</html>
