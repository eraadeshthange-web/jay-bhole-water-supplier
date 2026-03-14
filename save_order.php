<?php
$servername = "localhost";
$username = "owner_user";
$password = "YOUR_PASSWORD";
$dbname = "water_supplier";

$conn = new mysqli($servername, $username, $password, $dbname);

$name = $_POST['name'];
$address = $_POST['address'];
$quantity = $_POST['quantity'];
$type = $_POST['type'];

$sql = "INSERT INTO orders (name, address, quantity, type) VALUES ('$name','$address','$quantity','$type')";
$conn->query($sql);

// Send WhatsApp link (owner gets notified)
$orderMessage = "New Order: $name, $address, $quantity jars, Type: $type";
header("Location: https://wa.me/919623634224?text=" . urlencode($orderMessage));
?>