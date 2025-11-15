<?php
session_start(); // Start the session
include '../include/db.php'; // Include database connection

// Check for any messages
if (isset($_SESSION['patient_message'])) {
    echo "<script>alert('" . $_SESSION['patient_message'] . "');</script>";
    unset($_SESSION['patient_message']); // Clear the message after displaying
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients List</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 1em;
            text-align: left;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4a90e2;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .delete-button {
            display: inline-block;
            padding: 6px 10px;
            background-color: #FF4500; /* OrangeRed */
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 5px;
        }

        .update-button {
            display: inline-block;
            padding: 6px 10px;
            background-color: #4CAF50; /* Green */
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Patients List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Disease</th>
            <th>Actions</th>
        </tr>

        <?php
        // Fetch patients from the database
        $sql = "SELECT * FROM patient ORDER BY pat_name ASC"; // Order by name
        $result = $conn->query($sql);

        // Check if any patients exist
        if ($result->num_rows > 0) {
            // Output each patient as a row in the table
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['pat_id']."</td>
                        <td>".$row['pat_name']."</td>
                        <td>".$row['pat_age']."</td>
                        <td>".$row['disease']."</td>
                        <td>
                            <a href='update.php?pat_id=".$row['pat_id']."' class='update-button'>Update</a>
                            <a href='delete.php?pat_id=".$row['pat_id']."' class='delete-button' 
                               onclick=\"return confirm('Are you sure you want to delete this patient?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No patients found</td></tr>";
        }
        ?>
    </table>

    <div style="text-align: center;">
        <a href="add.php" style="padding: 10px 15px; background-color: #4a90e2; color: white; text-decoration: none; border-radius: 5px;">Add Patient</a>
    </div>
</div>
</body>
</html>
