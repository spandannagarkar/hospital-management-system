<?php
session_start();
include 'include/db.php'; // Adjust path based on actual location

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
    <title>Appointments Scheduled</title>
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
        .delete-button {
            background-color: #90EE90; /* Light green background */
            color: black; /* Text color */
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #008000; /* Dark green border */
            transition: background-color 0.3s;
        }
        .delete-button:hover {
            background-color: #32CD32; /* Medium green on hover */
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Appointments Scheduled</h2>
    <table>
        <tr>
            <th>Patient Name</th>
            <th>Doctor Name</th>
            <th>Appointment Date</th>
            <th>Description</th>
            <th>Actions</th> <!-- New column for actions -->
        </tr>
        <?php
        // Fetch appointments from the database ordered by patient name
        $sql = "SELECT a.id, a.*, p.pat_name, d.doc_name 
                FROM appointment a
                JOIN patient p ON a.pat_id = p.pat_id
                JOIN doctor d ON a.doc_id = d.doc_id
                ORDER BY p.pat_name ASC"; // Order by patient name
        $result = $conn->query($sql);

        if (!$result) {
            echo "Error: " . $conn->error; // Output any SQL errors
        } elseif ($result->num_rows > 0) {
            // Output each appointment as a row in the table
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['pat_name']) . "</td>
                        <td>" . htmlspecialchars($row['doc_name']) . "</td>
                        <td>" . htmlspecialchars($row['appointment_date']) . "</td>
                        <td>" . htmlspecialchars($row['description']) . "</td>
                        <td>
                            <a href='delete_appointments.php?id=" . $row['id'] . "' 
                               class='delete-button' 
                               onclick=\"return confirm('Are you sure you want to delete this appointment?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No appointments found</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
