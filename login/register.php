<?php
session_start(); // Start the session
include '../include/db.php'; // Include your database connection file

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password); // "ss" indicates the type (string, string)

    // Execute the statement
    if ($stmt->execute()) {
        // Registration successful, redirect to login with success message
        header("Location: login.php?success=Registered successfully! You can now log in.");
        exit();
    } else {
        // Handle error (e.g., user already exists)
        echo "Error: " . $stmt->error;
    }

    $stmt->close(); // Close the statement
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #DDA0DD; /* Light purple background */
        }
        .container {
            background-color: #FFE5B4; /* Orange background for the form */
            width: 400px; /* Adjust the width as needed */
            margin: 100px auto; /* Center the form */
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        h1, h2 {
            text-align: center; /* Center the headings */
            color: #333; /* Heading color */
        }
        input[type="text"], input[type="password"] {
            width: calc(100% - 20px); /* Full width minus padding */
            padding: 10px; /* Padding inside input fields */
            margin: 10px 0; /* Space between inputs */
            border: 1px solid #ccc; /* Border color */
            border-radius: 5px; /* Rounded corners */
            box-sizing: border-box; /* Include padding and border in element's total width */
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome to Hospital Management</h1>
    <h2>Register</h2>

    <form action="register.php" method="POST">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="register" value="Register">
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
