<?php
$host = 'localhost';
$user = 'root';
$password = 'Spandan@1624';
$dbname = 'hospital_db';
// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
