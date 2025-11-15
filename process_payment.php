<?php
session_start(); // Start the session
if (!isset($_SESSION['username'])) {
    header("Location: login/login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "hospital_db");

// Check for connection errors
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get the form data
$patient_id = $_POST['patient_id'];
$amount = $_POST['amount'];

// Insert payment record (make sure your payments table has the right structure)
$sql = "INSERT INTO payments (patient_id, amount) VALUES (?, ?)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("id", $patient_id, $amount); // Assuming amount is a decimal (use "d" for double)

if ($stmt->execute()) {
    // Redirect to download receipt after successful payment processing
    header("Location: download_recipt.php?payment_id=" . $mysqli->insert_id);
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$mysqli->close();
