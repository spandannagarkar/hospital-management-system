<?php
session_start(); // Start the session
include '../include/db.php'; // Include database connection

// Handle the form submission
if (isset($_POST['submit'])) {
    $pat_name = $_POST['pat_name'];
    $pat_age = $_POST['pat_age'];
    $disease = $_POST['disease'];

    $sql = "INSERT INTO patient (pat_name, pat_age, disease) VALUES ('$pat_name', '$pat_age', '$disease')";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['patient_message'] = "Patient added successfully!"; // Set session variable
        header("Location: list.php"); // Redirect to the patient list
        exit(); // Prevent further script execution
    } else {
        $_SESSION['patient_message'] = "Error: " . $conn->error; // Set session variable for error
        header("Location: list.php"); // Redirect to the patient list
        exit(); // Prevent further script execution
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .add {
            max-width: 400px;
            margin: auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #4a90e2;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #357ABD;
        }
    </style>
</head>
<body>
<div class="add">
    <h2>Add Patient</h2>
    <form action="add.php" method="POST">
        <input type="text" name="pat_name" placeholder="Patient Name" required>
        <input type="number" name="pat_age" placeholder="Age" required>
        <input type="text" name="disease" placeholder="Disease" required>
        <input type="submit" name="submit" value="Add Patient">
    </form>
</div>
</body>
</html>
