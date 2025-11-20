<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = ""; // your database password
$dbname = "flower_shop";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];
$flowers = isset($_POST['flower']) ? implode(", ", $_POST['flower']) : ''; // Convert array to string
$quantity = $_POST['quantity'];
$event_type = $_POST['event'];
$payment_method = $_POST['payment'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO wholesale_orders (name, email, address, flowers, quantity, event_type, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssiss", $name, $email, $address, $flowers, $quantity, $event_type, $payment_method);

// Execute the statement
if ($stmt->execute()) {
    // If the order is successful, show an alert with JavaScript
    echo "<script type='text/javascript'>
            window.onload = function() {
                alert('Your wholesale order has been submitted successfully!');
            }
          </script>";
} else {
    // If there's an error, show an alert with JavaScript
    echo "<script type='text/javascript'>
            window.onload = function() {
                alert('Error: " . $stmt->error . "');
            }
          </script>";
}

// Close the connection
$stmt->close();
$conn->close();
?>
