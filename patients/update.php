<?php
include '../include/db.php'; // Include database connection

if (isset($_GET['pat_id'])) {
    $pat_id = $_GET['pat_id'];

    // Fetch existing patient data
    $sql = "SELECT * FROM patient WHERE pat_id = '$pat_id'";
    $result = $conn->query($sql);
    $patient = $result->fetch_assoc();

    // Check if patient data was found
    if (!$patient) {
        echo "Patient not found.";
        exit(); // Stop execution if patient not found
    }

    if (isset($_POST['update'])) {
        $pat_name = $_POST['pat_name'];
        $pat_age = $_POST['pat_age'];
        $disease = $_POST['disease'];

        // Update the patient record
        $update_sql = "UPDATE patient SET pat_name = '$pat_name', pat_age = '$pat_age', disease = '$disease' WHERE pat_id = '$pat_id'";
        if ($conn->query($update_sql) === TRUE) {
            header("Location: list.php");
            exit(); // Make sure to exit after header redirection
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
} else {
    echo "No patient ID provided.";
    exit(); // Stop execution if no patient ID is provided
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Update Patient</h2>
    <form action="update.php?pat_id=<?php echo htmlspecialchars($pat_id); ?>" method="POST">
        <input type="text" name="pat_name" value="<?php echo htmlspecialchars($patient['pat_name']); ?>" required>
        <input type="number" name="pat_age" value="<?php echo htmlspecialchars($patient['pat_age']); ?>" required>
        <input type="text" name="disease" value="<?php echo htmlspecialchars($patient['disease']); ?>" required>
        <input type="submit" name="update" value="Update Patient">
    </form>
</div>
</body>
</html>
