<?php
session_start();
include 'include/db.php'; // Adjust path based on actual location

// Check if an ID was provided
if (isset($_GET['id'])) {
    $appointmentId = intval($_GET['id']); // Get the appointment ID and ensure it's an integer

    // Fetch appointment details before deletion
    $sql = "SELECT pat_id, doc_id, appointment_date, description FROM appointment WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Get the details of the appointment
        $row = $result->fetch_assoc();

        // Insert the appointment into the deleted_appointments table
        $insertSql = "INSERT INTO deleted_appointments (pat_id, doc_id, appointment_date, description) VALUES (?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iiss", $row['pat_id'], $row['doc_id'], $row['appointment_date'], $row['description']);
        $insertStmt->execute();

        // Now delete the appointment from the appointment table
        $deleteSql = "DELETE FROM appointment WHERE id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $appointmentId);
        $deleteStmt->execute();

        // Set a success message
        $_SESSION['appointment_message'] = "Appointment deleted successfully.";
    } else {
        $_SESSION['appointment_message'] = "No appointment found with that ID.";
    }
} else {
    $_SESSION['appointment_message'] = "No appointment ID provided.";
}

header("Location: appointments.php"); // Redirect back to appointments page
exit();
