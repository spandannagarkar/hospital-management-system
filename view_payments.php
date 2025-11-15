<?php
session_start(); // Start the session
if (!isset($_SESSION['username'])) {
    header("Location: login/login.php");
    exit();
}

// Database connection (adjust credentials if necessary)
$mysqli = new mysqli("localhost", "root", "Spandan@1624", "hospital_db"); // Replace with your password

// Check for connection errors
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch payment records from the database
$sql = "SELECT p.id, p.amount, p.status, t.treatment_name FROM payments p JOIN treatments t ON p.treatment_id = t.id";
$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Payments</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8; /* Light background color */
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #FF7F50; /* Coral color for header */
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2; /* Light gray for alternate rows */
        }

        tr:hover {
            background-color: #FF4500; /* Darker coral on hover */
            color: white;
        }

        .download-btn {
            background-color: #FF7F50; /* Coral color for button */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 10px;
        }

        .download-btn:hover {
            background-color: #FF4500; /* Darker coral on hover */
        }
    </style>
</head>
<body>

<h1>View Payments</h1>

<table>
    <thead>
        <tr>
            <th>Receipt ID</th>
            <th>Treatment</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['treatment_name']; ?></td>
                    <td><?php echo $row['amount']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="download_recipt.php?id=<?php echo $row['id']; ?>" class="download-btn">Download Receipt</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No receipts found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>

<?php
// Close the database connection
$mysqli->close();
?>
