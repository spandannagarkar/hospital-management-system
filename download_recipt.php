<?php
session_start(); // Start the session
if (!isset($_SESSION['username'])) {
    header("Location: login/login.php");
    exit();
}

// Check if payment_id is set
if (isset($_GET['payment_id'])) {
    $payment_id = $_GET['payment_id'];

    // Database connection
    $mysqli = new mysqli("localhost", "root", "", "hospital_db");
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    // Fetch payment details using the payment_id
    $result = $mysqli->query("SELECT * FROM payments WHERE id = $payment_id");

    // Generate PDF receipt with FPDF
    if ($result->num_rows > 0) {
        // Retrieve payment data
        $payment = $result->fetch_assoc();

        // Use FPDF to create the PDF receipt
        require('fpdf/fpdf.php');

        class PDF extends FPDF {
            function Header() {
                $this->SetFont('Arial', 'B', 12);
                $this->Cell(0, 10, 'Payment Receipt', 0, 1, 'C');
                $this->Ln(10);
            }

            function Footer() {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
            }
        }

        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 12);

        // Add payment details to the PDF
        $pdf->Cell(0, 10, 'Payment ID: ' . $payment['id'], 0, 1);
        $pdf->Cell(0, 10, 'Patient ID: ' . $payment['patient_id'], 0, 1);
        $pdf->Cell(0, 10, 'Treatment ID: ' . $payment['treatment_id'], 0, 1);
        // Add more details as needed

        $pdf->Output('D', 'receipt.pdf'); // Force download of the PDF
    } else {
        echo "No payment found with the provided ID.";
    }

    $mysqli->close();
} else {
    echo "Payment ID not provided.";
}

