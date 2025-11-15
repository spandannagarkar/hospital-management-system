<?php
session_start(); // Start the session
if (!isset($_SESSION['username'])) {
    header("Location: login/login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "Spandan@1624", "hospital_db");

// Check for connection errors
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch patients for the dropdown
$patients = $mysqli->query("SELECT id, name FROM patients");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Payment Page</h1>
    <form action="process_payment.php" method="POST">
        <div class="form-group">
            <label for="patient_id">Patient:</label>
            <select name="patient_id" id="patient_id" required>
                <option value="">Select Patient</option>
                <?php while ($row = $patients->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="amount">Amount:</label>
            <input type="number" name="amount" id="amount" required>
        </div>

        <input type="submit" value="Submit Payment">
    </form>
    <a href="welcom.php">Back to Welcome Page</a>
</div>
</body>
</html>

<?php
$mysqli->close();
?>
