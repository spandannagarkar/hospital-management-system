<?php
session_start();
include 'include/db.php'; // Adjust the path as needed

// Check for any messages
if (isset($_SESSION['appointment_message'])) {
    echo "<script>alert('" . $_SESSION['appointment_message'] . "');</script>";
    unset($_SESSION['appointment_message']); // Clear the message after displaying
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled Appointments</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFE5B4; /* Light orange background */
        }
        .container {
            width: 80%;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9); /* White background with transparency */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #FF7F50; /* Coral color */
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Cancelled Appointments</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Appointment Date</th>
            <th>Description</th>
        </tr>
        <?php
        // Fetch cancelled appointments from the database
        $sql = "SELECT da.*, p.pat_name, d.doc_name 
                FROM deleted_appointments da
                JOIN patient p ON da.pat_id = p.pat_id
                JOIN doctor d ON da.doc_id = d.doc_id
                ORDER BY p.pat_name ASC"; // Order by patient name
        $result = $conn->query($sql);

        if (!$result) {
            echo "Error: " . $conn->error; // Output any SQL errors
        } elseif ($result->num_rows > 0) {
            // Output each cancelled appointment as a row in the table
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['pat_name']) . "</td>
                        <td>" . htmlspecialchars($row['doc_name']) . "</td>
                        <td>" . htmlspecialchars($row['appointment_date']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No cancelled appointments found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
