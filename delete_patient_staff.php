<?php
// Include the database connection and functions
include('db_connect.php');
include('functions.php');

// Start the session and check if the user is logged in as 'staff' or 'admin'
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}

// Check if the patient_id is provided in the URL
if (isset($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];

    // Check if the patient is registered in the system
    $query = "SELECT * FROM users WHERE user_id = :patient_id AND role = 'patient'";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        // Proceed with deletion if the patient exists
        $query = "DELETE FROM users WHERE user_id = :patient_id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Patient account deleted successfully.';
        } else {
            $_SESSION['message'] = 'Failed to delete patient account.';
        }
    } else {
        $_SESSION['message'] = 'Patient not found or invalid patient ID.';
    }
} else {
    $_SESSION['message'] = 'No patient ID provided.';
}

// Redirect to the manage patients page
header("Location: manage_patients_staff.php");
exit();
?>
