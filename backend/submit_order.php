<?php
// Database connection settings
$servername = "localhost";  // Change if using a different host
$username = "root";         // Your MySQL username
$password = "";             // Your MySQL password
$dbname = "flower_shop";    // Name of your database

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $flower = $_POST['flower'];
    $quantity = $_POST['quantity'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment'];

    // Prepare SQL query to insert the order data
    $sql = "INSERT INTO orders (flower, quantity, name, address, payment_method)
            VALUES ('$flower', '$quantity', '$name', '$address', '$payment_method')";

    // Execute the query and check for success
    if ($conn->query($sql) === TRUE) {
        // If the order is submitted successfully, show a JavaScript alert
        echo "<script type='text/javascript'>
                window.onload = function() {
                    alert('Order submitted successfully!');
                }
              </script>";
    } else {
        // If there's an error in the query, show an error message
        echo "<script type='text/javascript'>
                window.onload = function() {
                    alert('Error: " . $conn->error . "');
                }
              </script>";
    }

    // Close the connection
    $conn->close();
}
?>
