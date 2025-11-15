<?php
include '../include/db.php'; // Include database connection

// Check if 'doc_id' is set in the URL
if (isset($_GET['doc_id'])) {
    $doc_id = $_GET['doc_id'];

    // Fetch existing doctor data
    $sql = "SELECT * FROM doctor WHERE doc_id = '$doc_id'";
    $result = $conn->query($sql);

    // Check if the query was successful and the doctor was found
    if ($result && $result->num_rows > 0) {
        $doctor = $result->fetch_assoc(); // Fetch the doctor's data
    } else {
        echo "Doctor not found.";
        exit(); // Stop execution if the doctor is not found
    }

    // Check if the form has been submitted
    if (isset($_POST['update'])) {
        $doc_name = $_POST['doc_name'];
        $specialization = $_POST['specialization'];

        // Update the doctor record
        $update_sql = "UPDATE doctor SET doc_name = '$doc_name', specialization = '$specialization' WHERE doc_id = '$doc_id'";
        
        if ($conn->query($update_sql) === TRUE) {
            echo "Doctor record updated successfully!";
            header("Location: list.php"); // Redirect to the list after successful update
            exit(); // Make sure to exit after redirection
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
} else {
    echo "No doctor ID provided.";
    exit(); // Stop execution if no doctor ID is provided
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="../style.css">
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update this record?");
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Update Doctor</h2>
    <form action="update1.php?doc_id=<?php echo htmlspecialchars($doc_id); ?>" method="POST" onsubmit="return confirmUpdate();">
        <input type="text" name="doc_name" value="<?php echo htmlspecialchars($doctor['doc_name']); ?>" required>
        <input type="text" name="specialization" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
        <input type="submit" name="update" value="Update Doctor">
    </form>
</div>
</body>
</html>
