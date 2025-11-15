<?php
session_start();
include 'include/db.php'; // Adjust the path based on your structure

// SQL query to fetch treatment records along with doctor and patient details
$sql = "
    SELECT t.treatment_id, t.doc_id, p.pat_name, t.treatment_date, t.cost 
    FROM treatment t
    JOIN patient p ON t.pat_id = p.pat_id
    ORDER BY t.treatment_date DESC"; // Order by treatment date

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Records</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFE5B4; /* Light orange background */
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
            background-color: rgba(255, 255, 255, 0.9); /* White background with transparency */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        h1 {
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
        tr:nth-child(even) {
            background-color: #FFE5B4; /* Light orange for even rows */
        }
        tr:hover {
            background-color: #FF4500; /* Darker coral on hover */
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Treatment Records</h1>

    <?php
    // Display success or error message
    if (isset($_SESSION['treatment_message'])) {
        echo "<p>" . $_SESSION['treatment_message'] . "</p>";
        unset($_SESSION['treatment_message']);
    }
    ?>

    <table>
        <tr>
            <th>Treatment ID</th>
            <th>Doctor ID</th>
            <th>Patient Name</th>
            <th>Treatment Date</th>
            <th>Cost</th>
        </tr>

        <?php
        if ($result) {
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . htmlspecialchars($row['treatment_id']) . "</td>
                        <td>" . htmlspecialchars($row['doc_id']) . "</td>
                        <td>" . htmlspecialchars($row['pat_name']) . "</td>
                        <td>" . htmlspecialchars($row['treatment_date']) . "</td>
                        <td>" . htmlspecialchars($row['cost']) . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No treatment records found.</td></tr>"; // Message if no records exist
            }
        } else {
            echo "<tr><td colspan='5'>An error occurred while fetching records. Please try again later.</td></tr>";
            error_log("SQL Error: " . $conn->error); // Log the error for debugging
        }
        ?>

    </table>
</div>

</body>
</html>

<?php
$conn->close();
?>
