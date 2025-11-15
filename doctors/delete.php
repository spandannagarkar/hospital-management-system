<?php
session_start();
include '../include/db.php'; // Adjust path based on actual location

// Check if doc_id is set in the URL
if (isset($_GET['doc_id'])) {
    $doc_id = $_GET['doc_id'];

    // Delete the doctor from the database
    $sql = "DELETE FROM doctor WHERE doc_id = '$doc_id'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['doctor_message'] = "Doctor deleted successfully!";
    } else {
        $_SESSION['doctor_message'] = "Error deleting record: " . $conn->error;
    }
} else {
    $_SESSION['doctor_message'] = "Doctor ID is not set.";
}

// Redirect to the list page
header("Location: list.php"); // Redirect to the list page
exit();
