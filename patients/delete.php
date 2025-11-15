<?php
session_start(); // Start the session
include '../include/db.php'; // Include database connection

if (isset($_GET['pat_id'])) {
    $pat_id = $_GET['pat_id'];

    // First, delete related appointments
    $sqlDeleteAppointments = "DELETE FROM appointment WHERE pat_id = '$pat_id'";
    $conn->query($sqlDeleteAppointments); // Execute the delete query for appointments

    // Now, delete patient record from the database
    $sqlDeletePatient = "DELETE FROM patient WHERE pat_id = '$pat_id'";
    if ($conn->query($sqlDeletePatient) === TRUE) {
        $_SESSION['patient_message'] = "Patient deleted successfully."; // Set session message
        header("Location: list.php"); // Redirect back to patient list after deletion
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No patient ID provided.";
}
