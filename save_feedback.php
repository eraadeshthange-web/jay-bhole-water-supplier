<?php
// Database connection
$conn = new mysqli("localhost","owner_user","yourpassword","water_supplier");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect feedback data
$name = $_POST['customer_name'];
$text = $_POST['feedback_text'];

// Insert into feedback table
$sql = "INSERT INTO feedback (customer_name, feedback_text) VALUES ('$name','$text')";
$conn->query($sql);

// Redirect back to feedback page
header("Location: ../feedback.php");
?>