<?php
session_start(); // Start the session
include '../include/db.php'; // Include your database connection file

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepare the SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username); // "s" indicates the type (string)

    // Execute the statement
    if ($stmt->execute()) {
        $result = $stmt->get_result();

        if ($result->num_rows > 0) { // User found
            $user = $result->fetch_assoc();

            // Compare the entered password with the stored password
            if ($user['password'] === $password) { // Assuming no hashing for the password
                $_SESSION['username'] = $username; // Store username in session
                header("Location: ../welcom.php"); // Redirect to welcome page
                exit();
            }
            // You can choose to do nothing if invalid credentials
        }
        // No need to set an error message for invalid username/password
    }

    $stmt->close(); // Close the statement
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #e0f7fa; /* Light cyan background */
            font-family: 'Poppins', sans-serif; /* Consistent font */
            color: #333; /* Dark text color */
        }
        .container {
            width: 350px; /* Set container width */
            margin: 100px auto; /* Center the container */
            padding: 30px; /* Padding for the container */
            background-color: #ffffff; /* White background */
            border-radius: 15px; /* Rounded corners */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Shadow effect */
            text-align: center; /* Center text */
        }
        h2 {
            color: #00796b; /* Teal color for heading */
            margin-bottom: 20px; /* Space below heading */
        }
        form input[type="text"], form input[type="password"] {
            width: 100%; /* Full width inputs */
            padding: 10px; /* Padding for inputs */
            margin: 10px 0; /* Margin around inputs */
            border: 1px solid #00796b; /* Teal border for inputs */
            border-radius: 5px; /* Rounded corners for inputs */
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1); /* Inner shadow for inputs */
        }
        form input[type="submit"] {
            width: 100%; /* Full width button */
            padding: 10px; /* Padding for button */
            background-color: #00796b; /* Teal color */
            color: white; /* White text */
            border: none; /* No border */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor */
            font-weight: bold; /* Bold text */
            transition: background-color 0.3s; /* Transition effect */
        }
        form input[type="submit"]:hover {
            background-color: #004d40; /* Darker teal on hover */
        }
        p {
            margin-top: 15px; /* Margin above paragraph */
        }
        p a {
            color: #00796b; /* Teal color */
            font-weight: bold; /* Bold "Register here" */
            text-decoration: none; /* No underline */
            padding: 5px; /* Padding around link */
            border: 2px solid #00796b; /* Teal outline around text */
            border-radius: 5px; /* Rounded corners */
            display: inline-block; /* Fit tightly around text */
            background-color: #e0f7fa; /* Match background color */
            transition: background-color 0.3s, color 0.3s; /* Transition for hover effect */
        }
        p a:hover {
            background-color: #00796b; /* Darker teal background on hover */
            color: white; /* Change text color to white */
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<script>
    // Check for success message in URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const successMessage = urlParams.get('success');
    if (successMessage) {
        alert(successMessage); // Show alert if success message is present
    }
</script>
</body>
</html>
