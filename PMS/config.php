<?php
$host = "localhost"; // Change if using a different host
$user = "root"; // Default XAMPP MySQL user is 'root'
$password = "Praveen#0312"; // Default is an empty password
$database = "pharmacy_db"; // Change to your actual database name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
