<?php
session_start();
include '../include/db.php'; // Include your database connection file

// Check for any messages
if (isset($_SESSION['doctor_message'])) {
    echo "<script>alert('" . $_SESSION['doctor_message'] . "');</script>";
    unset($_SESSION['doctor_message']); // Clear the message after displaying
}

// SQL query to select doctor details in alphabetical order
$sql = "SELECT doc_id, doc_name, specialization FROM doctor ORDER BY doc_name ASC"; 
$result = $conn->query($sql); // Execute the query

// Start HTML structure with styles
echo "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Doctor List</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFE5B4; /* Light orange background */
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #FF7F50; /* Coral color */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: rgba(255, 255, 255, 0.9); /* White background with transparency */
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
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
        tr:nth-child(even) {
            background-color: #FFE5B4; /* Light orange for even rows */
        }
        tr:hover {
            background-color: #FF4500; /* Darker coral on hover */
            color: white;
        }
        .delete-button {
            display: inline-block;
            padding: 6px 10px;
            background-color: #4CAF50; /* Medium green */
            color: white;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 10px; /* Space between buttons */
        }
        .update-button {
            display: inline-block;
            padding: 6px 10px;
            background-color: #2196F3; /* Light blue */
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h2>Doctor List</h2>
    <table>
        <tr>
            <th>Doctor ID</th>
            <th>Doctor Name</th>
            <th>Specialization</th>
            <th>Actions</th>
        </tr>";

if ($result) { // Check if the query was successful
    if ($result->num_rows > 0) { // Check if there are any results
        $counter = 1; // Initialize a counter for sequential numbering
        while ($row = $result->fetch_assoc()) { // Fetch each row
            echo "<tr>
                    <td>" . $counter++ . "</td> <!-- Display sequential number -->
                    <td>" . htmlspecialchars($row['doc_name']) . "</td>
                    <td>" . htmlspecialchars($row['specialization']) . "</td>
                    <td>
                        <a href='update1.php?doc_id=" . $row['doc_id'] . "' class='update-button'>Update</a>
                        <a href='delete.php?doc_id=" . $row['doc_id'] . "' 
                           onclick=\"return confirm('Are you sure you want to delete this doctor?');\" 
                           class='delete-button'>Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No doctors found.</td></tr>"; // Message if no doctors exist
    }
} else {
    echo "<tr><td colspan='4'>An error occurred while fetching doctors. Please try again later.</td></tr>";
    error_log("SQL Error: " . $conn->error); // Log the error for debugging
}

// End the HTML table
echo "</table>";

// Close the database connection
$conn->close();

echo "</body></html>";
