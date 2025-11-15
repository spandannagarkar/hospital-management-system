<?php
include '../include/db.php'; // Include database connection

if (isset($_GET['pat_id'])) {
    $pat_id = $_GET['pat_id'];

    // Fetch existing patient data
    $sql = "SELECT * FROM patient WHERE pat_id = '$pat_id'";
    $result = $conn->query($sql);
    $patient = $result->fetch_assoc();

    if (isset($_POST['update'])) {
        $pat_name = $_POST['pat_name'];
        $pat_age = $_POST['pat_age'];
        $disease = $_POST['disease'];

        // Update the patient record
        $update_sql = "UPDATE patient SET pat_name = '$pat_name', pat_age = '$pat_age', disease = '$disease' WHERE pat_id = '$pat_id'";
        if ($conn->query($update_sql) === TRUE) {
            echo "Patient record updated successfully!";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient</title>
    <link rel="stylesheet" href="../css/style.css">
    <script>
        function confirmUpdate() {
            return confirm("Are you sure you want to update this record?");
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Update Patient</h2>
    <form action="update1.php?pat_id=<?php echo $pat_id; ?>" method="POST" onsubmit="return confirmUpdate();">
        <input type="text" name="pat_name" value="<?php echo $patient['pat_name']; ?>" required>
        <input type="number" name="pat_age" value="<?php echo $patient['pat_age']; ?>" required>
        <input type="text" name="disease" value="<?php echo $patient['disease']; ?>" required>
        <input type="submit" name="update" value="Update Patient">
    </form>
</div>
</body>
</html>
