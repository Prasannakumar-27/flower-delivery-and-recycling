<?php
// MySQL Database connection details
$servername = "localhost";
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "flower_shop"; // Your database name

// Create connection to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Flag for success message
$registration_success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Simple validation: Check if any fields are empty
    if (empty($name) || empty($email) || empty($password)) {
        echo "All fields are required.";
    } else {
        // Check if email format is valid
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Please enter a valid email address.";
        } else {
            // Hash the password
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);

            // Check if email already exists
            $check_email_query = "SELECT * FROM users WHERE email='$email'";
            $result = $conn->query($check_email_query);

            if ($result->num_rows > 0) {
                echo "This email is already registered.";
            } else {
                // Insert the user data into the database
                $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password_hashed')";

                if ($conn->query($sql) === TRUE) {
                    // Set the success flag
                    $registration_success = true;
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
        }
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flower Marketplace - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Registration Form -->
    <div class="register-container">
        <h2>Register to Blossom at Your Doorstep</h2>

        <?php if ($registration_success): ?>
            <script>
                alert("Registration successful! You can now login.");
                window.location.href = "index.html";  // Redirect to login page after successful registration
            </script>
        <?php else: ?>
            <form action="register.php" method="POST">
                <label for="name">Full Name:</label>
                <input type="text" name="name" required><br><br>

                <label for="email">Email:</label>
                <input type="email" name="email" required><br><br>

                <label for="password">Password:</label>
                <input type="password" name="password" required><br><br>

                <button type="submit">Register</button>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>
