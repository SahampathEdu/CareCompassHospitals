<?php
// Include the database connection and functions
include('db_connect.php');
include('functions.php');

// Start the session and check if the user is logged in as 'staff'
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

// Check if the appointment ID is provided
if (isset($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    // Check if the appointment exists and fetch the current status
    $query = "SELECT * FROM appointments WHERE appointment_id = :appointment_id AND status = 'pending'";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':appointment_id', $appointment_id);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Update the status of the appointment to 'approved'
        $update_query = "UPDATE appointments SET status = 'approved' WHERE appointment_id = :appointment_id";
        $update_stmt = $pdo->prepare($update_query);
        $update_stmt->bindParam(':appointment_id', $appointment_id);

        if ($update_stmt->execute()) {
            $_SESSION['message'] = "Appointment approved successfully.";
            header("Location: manage_appointments_staff.php");
            exit();
        } else {
            $_SESSION['message'] = "Failed to approve the appointment.";
        }
    } else {
        $_SESSION['message'] = "Appointment not found or already approved.";
    }
} else {
    $_SESSION['message'] = "Invalid appointment ID.";
}

// Redirect to manage appointments page with the message
header("Location: manage_appointments_staff.php");
exit();
?>
