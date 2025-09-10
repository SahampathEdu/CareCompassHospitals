<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if the patient ID is provided
if (isset($_GET['id'])) {
    $patient_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Delete the patient record from the database
    $sql = "DELETE FROM patients WHERE patient_id = '$patient_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Patient record deleted successfully.";
    } else {
        $_SESSION['error'] = "Error deleting patient record: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = "Patient ID not provided.";
}

// Redirect to manage_patients.php after deletion
header("Location: manage_patients_admin.php");
exit();
?>
