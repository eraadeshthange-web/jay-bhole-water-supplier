<?php
// Database connection
$conn = new mysqli("localhost","owner_user","yourpassword","water_supplier");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect product update data
$product = $_POST['product_name'];
$price = $_POST['price'];

// Update product price
$sql = "UPDATE products SET price='$price' WHERE product_name='$product'";
$conn->query($sql);

// Redirect back to admin panel
header("Location: ../admin.php");
?>