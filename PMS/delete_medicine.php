<?php
session_start();
include 'config.php';

// Allow both admin and pharmacist roles
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'pharmacist'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;

// Validate the ID
if (!$id || !is_numeric($id)) {
    echo "Invalid medicine ID.";
    exit();
}

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: manage_medicines.php");
exit();
?>
