<?php
session_start();
include 'include/db.php'; // Ensure the correct path to your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form inputs
    $doc_id = $_POST['doc_id'];
    $pat_id = $_POST['pat_id'];
    $treatment_date = $_POST['treatment_date'];
    $cost = $_POST['cost'];

    // Prepare and bind the statement
    $stmt = $conn->prepare("INSERT INTO treatment (doc_id, pat_id, treatment_date, cost) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $doc_id, $pat_id, $treatment_date, $cost); // i for integer, s for string

    if ($stmt->execute()) {
        $_SESSION['treatment_message'] = "Treatment record added successfully!";
    } else {
        $_SESSION['treatment_message'] = "Error adding treatment record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: treatment.php");
    exit();
}

// Fetch the list of doctors for the dropdown
$doctor_sql = "SELECT doc_id, doc_name FROM doctor";
$doctor_result = $conn->query($doctor_sql);

// Fetch the list of patients for the dropdown
$patient_sql = "SELECT pat_id, pat_name FROM patient"; // Adjust the patient table and field names as necessary
$patient_result = $conn->query($patient_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Treatment</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFE5B4; /* Light orange background */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9); /* White background with slight transparency */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin: 15px 0 5px;
        }
        select, input[type="number"], input[type="date"] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            background-color: #FF7F50; /* Coral color */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #FF4500; /* Darker coral on hover */
        }
        .message {
            text-align: center;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add Treatment Record</h1>
        <form method="POST" action="">
            <label for="doc_id">Doctor:</label>
            <select name="doc_id" required>
                <option value="">Select Doctor</option>
                <?php
                // Populate the dropdown with doctors
                if ($doctor_result->num_rows > 0) {
                    while ($row = $doctor_result->fetch_assoc()) {
                        echo "<option value='" . $row['doc_id'] . "'>" . htmlspecialchars($row['doc_name']) . "</option>";
                    }
                } else {
                    echo "<option value=''>No doctors available</option>";
                }
                ?>
            </select>

            <label for="pat_id">Patient:</label>
            <select name="pat_id" required>
                <option value="">Select Patient</option>
                <?php
                // Populate the dropdown with patients
                if ($patient_result->num_rows > 0) {
                    while ($row = $patient_result->fetch_assoc()) {
                        echo "<option value='" . $row['pat_id'] . "'>" . htmlspecialchars($row['pat_name']) . "</option>";
                    }
                } else {
                    echo "<option value=''>No patients available</option>";
                }
                ?>
            </select>

            <label for="treatment_date">Treatment Date:</label>
            <input type="date" name="treatment_date" required>

            <label for="cost">Cost:</label>
            <input type="number" name="cost" required>

            <input type="submit" value="Add Treatment">
        </form>

        <?php
        if (isset($_SESSION['treatment_message'])) {
            echo "<p class='message'>" . $_SESSION['treatment_message'] . "</p>";
            unset($_SESSION['treatment_message']);
        }
        ?>
    </div>
</body>
</html>
