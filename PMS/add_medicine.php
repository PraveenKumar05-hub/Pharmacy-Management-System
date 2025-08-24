<?php
session_start();
include 'config.php'; // Include database connection

// Allow access only to admin and pharmacist
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'pharmacist'])) {
    header("Location: login.php");
    exit();
}

// Initialize error variable
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve and validate form data
    $name = trim($_POST['name'] ?? '');
    $manufacturer = trim($_POST['manufacturer'] ?? '');
    $price = isset($_POST['price']) ? filter_var($_POST['price'], FILTER_VALIDATE_FLOAT) : false;
    $stock = isset($_POST['stock']) ? filter_var($_POST['stock'], FILTER_VALIDATE_INT) : false;
    $expiry_date = $_POST['expiry_date'] ?? '';

    // Ensure expiry_date is a valid date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date)) {
        $error = "Invalid expiry date format. Use YYYY-MM-DD.";
    }

    // Proceed only if all fields are valid
    if (empty($error) && !empty($name) && !empty($manufacturer) && $price !== false && $stock !== false) {
        $stmt = $conn->prepare("INSERT INTO medicines (name, manufacturer, price, stock, expiry_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $manufacturer, $price, $stock, $expiry_date);

        if ($stmt->execute()) {
            header("Location: manage_medicines.php?success=1");
            exit();
        } else {
            $error = "Error adding medicine. Please try again.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all fields correctly.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { display: inline-block; text-align: left; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        input, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
        .error { color: red; }
    </style>
</head>
<body>

    <h2>Add New Medicine</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Medicine Name" required><br>
        <input type="text" name="manufacturer" placeholder="Manufacturer" required><br> 
        <input type="number" name="price" placeholder="Price" step="0.01" required><br>
        <input type="number" name="stock" placeholder="Stock Quantity" required><br>
        <input type="date" name="expiry_date" required><br>
        <button type="submit">Add Medicine</button>
    </form>

</body>
</html>
