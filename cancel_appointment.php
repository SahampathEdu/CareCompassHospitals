<?php 
// Include necessary files
require_once 'db_connect.php';
require_once 'functions.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's ID
$user_id = $_SESSION['user_id'];

// Check if appointment_id is passed in the URL
if (isset($_GET['appointment_id'])) {
    $appointment_id = $_GET['appointment_id'];

    // Verify that the appointment belongs to the logged-in user
    $query = "SELECT * FROM appointments WHERE appointment_id = ? AND user_id = ? AND status = 'Pending'";
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("ii", $appointment_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // If the appointment exists and is still pending
        if ($result->num_rows > 0) {
            // Update the status of the appointment to "Cancelled"
            $update_query = "UPDATE appointments SET status = 'Cancelled' WHERE appointment_id = ?";
            if ($update_stmt = $mysqli->prepare($update_query)) {
                $update_stmt->bind_param("i", $appointment_id);
                $update_stmt->execute();

                // Redirect back to the appointments page with a success message
                $_SESSION['message'] = "Appointment cancelled successfully.";
                header("Location: view_appointments.php");
                exit();
            }
        } else {
            // If the appointment is not found or is not pending
            $_SESSION['message'] = "Appointment not found or cannot be cancelled.";
            header("Location: view_appointments.php");
            exit();
        }
    } else {
        // If query preparation fails
        $_SESSION['message'] = "Error preparing the query.";
        header("Location: view_appointments.php");
        exit();
    }
} else {
    // If appointment_id is not provided in the URL
    $_SESSION['message'] = "Invalid request. No appointment ID provided.";
    header("Location: view_appointments.php");
    exit();
}
?>
