<?php
include '../include/db.php'; // Include database connection

if (isset($_GET['doc_id'])) {
    $doc_id = $_GET['doc_id'];

    // Fetch existing doctor data
    $sql = "SELECT * FROM doctor WHERE doc_id = '$doc_id'";
    $result = $conn->query($sql);
    $doctor = $result->fetch_assoc();

    if (!$doctor) {
        echo "Doctor not found.";
        exit();
    }

    if (isset($_POST['update'])) {
        $doc_name = $_POST['doc_name'];
        $specialization = $_POST['specialization'];
        $salary = $_POST['salary'];

        // Update the doctor record
        $update_sql = "UPDATE doctor SET doc_name = '$doc_name', specialization = '$specialization', salary = '$salary' WHERE doc_id = '$doc_id'";
        if ($conn->query($update_sql) === TRUE) {
            echo "<script>alert('Doctor updated successfully!'); window.location.href='list.php';</script>";
        } else {
            echo "<script>alert('Error updating record: " . $conn->error . "'); window.location.href='list.php';</script>";
        }
    }
} else {
    echo "No doctor ID provided.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Doctor</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Update Doctor</h2>
    <form action="update_doctor.php?doc_id=<?php echo htmlspecialchars($doc_id); ?>" method="POST">
        <input type="text" name="doc_name" value="<?php echo htmlspecialchars($doctor['doc_name']); ?>" required>
        <input type="text" name="specialization" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required>
        <input type="number" name="salary" value="<?php echo htmlspecialchars($doctor['salary']); ?>" required>
        <input type="submit" name="update" value="Update Doctor">
    </form>
</div>
</body>
</html>
