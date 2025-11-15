<?php

function fetchAllPatients($conn) {
    $result = $conn->query("SELECT * FROM patients");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function fetchAllDoctors($conn) {
    $result = $conn->query("SELECT * FROM doctors");
    return $result->fetch_all(MYSQLI_ASSOC);
}

?>
