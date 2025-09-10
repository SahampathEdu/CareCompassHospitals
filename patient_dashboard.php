<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has a patient role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = get_user_by_id($user_id); // Get logged-in user data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/patient_dashboard.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, Patient</h2>
        <p>You are logged in as: <?php echo htmlspecialchars($user['full_name']); ?></p>

        <h3>Patient Actions</h3>
        <ul>
            <li><a href="edit_profile.php">Edit Your Profile</a></li>
            <li><a href="view_medical_records.php">View Your Medical Records</a></li>
            <li><a href="book_appointment.php">Book a New Appointment</a></li>
            <li><a href="view_appointments.php">View Your Appointments</a></li>
            <li><a href="cancel_appointment.php">Cancel an Appointment</a></li>
        </ul>

        <h3>Other Actions</h3>
        <ul>
            <li><a href="submit_query.php">Submit a Query</a></li>
            <li><a href="feedback.php">Provide Feedback</a></li>
        </ul>

        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
