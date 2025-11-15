<?php
session_start(); // Start the session

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    echo "User not found. Please log in again.";
    exit();
}

// Database connection
include 'include/db.php'; // Include your database connection file

// Fetch user information (if needed)
// You can customize this part to fetch user data if required
$username = $_SESSION['username']; // Get the username from the session

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFE5B4; /* Light orange background color */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9); /* White background with a slight transparency */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .tabs {
            display: flex;
            flex-wrap: wrap; /* Allow wrapping of tabs */
            justify-content: center;
            margin-bottom: 20px;
        }
        .tab {
            padding: 10px 20px;
            margin: 5px;
            border: 1px solid #FF7F50;
            border-radius: 5px;
            background-color: #FF7F50; /* Coral color for tabs */
            color: white;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .tab:hover {
            background-color: #FF4500; /* Darker coral on hover */
        }
        .tab.active {
            background-color: #FF4500; /* Active tab color */
        }
        .tab-content {
            display: none; /* Hide tab content by default */
        }
        .tab-content.active {
            display: block; /* Show active tab content */
        }
        /* Logout button styling */
        .logout-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #FF7F50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
    <script>
        function openTab(evt, tabName) {
            // Hide all tab contents
            var tabContents = document.getElementsByClassName("tab-content");
            for (var i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.remove("active");
            }

            // Remove active class from all tabs
            var tabs = document.getElementsByClassName("tab");
            for (var i = 0; i < tabs.length; i++) {
                tabs[i].classList.remove("active");
            }

            // Show the current tab content and set the current tab as active
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>
</head>
<body>
<div class="container">
    <h1>Welcome to the Hospital Management System, <?php echo htmlspecialchars($username); ?>!</h1>
    
    <div class="tabs">
        <a href="#addDoctor" class="tab active" onclick="openTab(event, 'addDoctor')">Add Doctor</a>
        <a href="#viewDoctors" class="tab" onclick="openTab(event, 'viewDoctors')">View Doctors</a>
        <a href="#addPatient" class="tab" onclick="openTab(event, 'addPatient')">Add Patient</a>
        <a href="#viewPatients" class="tab" onclick="openTab(event, 'viewPatients')">View Patients</a>
        <a href="#scheduleAppointment" class="tab" onclick="openTab(event, 'scheduleAppointment')">Schedule Appointment</a>
        <a href="#appointments" class="tab" onclick="openTab(event, 'appointments')">Appointments Scheduled by Patients</a>
        <a href="#cancelledAppointments" class="tab" onclick="openTab(event, 'cancelledAppointments')">Cancelled Appointments</a>
        <a href="#addTreatment" class="tab" onclick="openTab(event, 'addTreatment')">Add Treatment Records</a>
        <a href="#viewTreatment" class="tab" onclick="openTab(event, 'viewTreatment')">View Treatment</a>
        <a href="#payment" class="tab" onclick="openTab(event, 'payment')">Payment</a>
        <a href="#viewPayments" class="tab" onclick="openTab(event, 'viewPayments')">View Payments</a>
        <a href="#downloadReceipts" class="tab" onclick="openTab(event, 'downloadReceipts')">Download Receipts</a>
    </div>

    <div id="addDoctor" class="tab-content active">
        <p><a href="doctors/add.html">Go to Add Doctor</a></p>
    </div>

    <div id="viewDoctors" class="tab-content">
        <p><a href="doctors/list.php">Go to View Doctors</a></p>
    </div>

    <div id="addPatient" class="tab-content">
        <p><a href="patients/add.html">Go to Add Patient</a></p>
    </div>

    <div id="viewPatients" class="tab-content">
        <p><a href="patients/list.php">Go to View Patients</a></p>
    </div>

    <div id="scheduleAppointment" class="tab-content">
        <p><a href="appointments/schedule.php">Go to Schedule Appointment</a></p>
    </div>

    <div id="appointments" class="tab-content">
        <p><a href="appointments.php">Go to View Appointments</a></p>
    </div>

    <div id="cancelledAppointments" class="tab-content">
        <p><a href="deleted_appointments.php">Go to Cancelled Appointments</a></p>
    </div>

    <div id="addTreatment" class="tab-content">
        <p><a href="add_treatment.php">Go to Add Treatment Records</a></p>
    </div>

    <div id="viewTreatment" class="tab-content">
        <p><a href="treatment.php">Go to View Treatment</a></p>
    </div>

    <div id="payment" class="tab-content">
        <p><a href="payment.php">Go to Payment</a></p>
    </div>

    <div id="viewPayments" class="tab-content">
        <p><a href="view_payments.php">Go to View Payments</a></p>
    </div>

    <div id="downloadReceipts" class="tab-content">
        <h2>Download Receipts</h2>
        <table>
            <tr>
                <th>Receipt ID</th>
                <th>Treatment</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            // Fetch receipts for the logged-in user
            $sql = "SELECT p.id, t.treatment_name, p.amount, p.status, p.receipt_file 
                    FROM payments p 
                    JOIN treatments t ON p.treatment_id = t.id 
                    WHERE p.patient_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $patient_id); // Change this line according to your session variable or logic
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['id']) . "</td>
                            <td>" . htmlspecialchars($row['treatment_name']) . "</td>
                            <td>" . htmlspecialchars($row['amount']) . "</td>
                            <td>" . htmlspecialchars($row['status']) . "</td>
                            <td><a href='download_recipt.php?id=" . htmlspecialchars($row['id']) . "'>Download</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No receipts found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
