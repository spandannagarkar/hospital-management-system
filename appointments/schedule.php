<?php
session_start(); // Start the session
include '../include/db.php'; // Include database connection

// Handle the form submission
if (isset($_POST['schedule'])) {
    $pat_id = $_POST['pat_id'];
    $doc_id = $_POST['doc_id'];
    $appointment_date = $_POST['appointment_date'];
    $description = $_POST['description'];

    // Insert appointment into the database
    $sql = "INSERT INTO appointment (pat_id, doc_id, appointment_date, description) 
            VALUES ('$pat_id', '$doc_id', '$appointment_date', '$description')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['appointment_message'] = "Appointment scheduled successfully!";
        // Instead of redirecting, set a flag to show the alert
        $showAlert = true;
    } else {
        $_SESSION['appointment_message'] = "Error: " . $conn->error;
        $showAlert = false; // Do not show alert if there is an error
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Appointment</title>
    <link rel="stylesheet" href="../style.css">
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
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        select, input[type="date"], textarea {
            width: 80%;
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #FF7F50; /* Coral color */
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #FF6347; /* Darker coral */
        }
    </style>
    <script>
        // Function to show alert if set
        function showAlert(message) {
            if (message) {
                alert(message);
            }
        }
    </script>
</head>
<body onload="showAlert('<?php echo isset($showAlert) && $showAlert ? $_SESSION['appointment_message'] : ''; ?>')">
<div class="container">
    <h2>Schedule Appointment</h2>
    <form action="schedule.php" method="POST">
        <select name="pat_id" required>
            <option value="">Select Patient</option>
            <?php
            $patients = $conn->query("SELECT * FROM patient");
            while ($patient = $patients->fetch_assoc()) {
                echo "<option value='" . $patient['pat_id'] . "'>" . htmlspecialchars($patient['pat_name']) . "</option>";
            }
            ?>
        </select>

        <select name="doc_id" required>
            <option value="">Select Doctor</option>
            <?php
            $doctors = $conn->query("SELECT * FROM doctor");
            while ($doctor = $doctors->fetch_assoc()) {
                echo "<option value='" . $doctor['doc_id'] . "'>" . htmlspecialchars($doctor['doc_name']) . "</option>";
            }
            ?>
        </select>
        
        <label for="appointment_date">Appointment Date:</label>
        <input type="date" name="appointment_date" required>

        <textarea name="description" placeholder="Enter treatment description" rows="4" cols="75" required></textarea>

        <input type="submit" name="schedule" value="Schedule Appointment">
    </form>
</div>
</body>
</html>
