<?php
session_start();
include 'config.php';

// Allow both admin and pharmacist to access
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'pharmacist'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;

// Validate the ID to prevent SQL injection
if (!$id || !is_numeric($id)) {
    echo "Invalid medicine ID.";
    exit();
}

$result = $conn->query("SELECT * FROM medicines WHERE id = $id");
$medicine = $result->fetch_assoc();

if (!$medicine) {
    echo "Medicine not found.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'], FILTER_VALIDATE_INT);
    $expiry_date = $_POST['expiry_date'] ?? '';

    if ($name && $price !== false && $stock !== false && preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date)) {
        $stmt = $conn->prepare("UPDATE medicines SET name=?, price=?, stock=?, expiry_date=? WHERE id=?");
        $stmt->bind_param("sdisi", $name, $price, $stock, $expiry_date, $id);
        $stmt->execute();

        header("Location: manage_medicines.php");
        exit();
    } else {
        echo "Please enter valid input in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medicine</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        form { display: inline-block; text-align: left; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        input, button { width: 100%; padding: 10px; margin: 5px 0; }
        button { background-color: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <h2>Edit Medicine</h2>
    <form method="POST">
        <input type="text" name="name" value="<?php echo htmlspecialchars($medicine['name']); ?>" required><br>
        <input type="number" name="price" value="<?php echo htmlspecialchars($medicine['price']); ?>" step="0.01" required><br>
        <input type="number" name="stock" value="<?php echo htmlspecialchars($medicine['stock']); ?>" required><br>
        <input type="date" name="expiry_date" value="<?php echo htmlspecialchars($medicine['expiry_date']); ?>" required><br>
        <button type="submit">Update Medicine</button>
    </form>
</body>
</html>
