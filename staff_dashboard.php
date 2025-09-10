<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has a staff role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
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
    <title>Staff Dashboard - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/staff_dashboard.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, Staff Member</h2>
        <p>You are logged in as: <?php echo htmlspecialchars($user['full_name']); ?></p>

        <h3>Staff Actions</h3>
        <ul>
            <li><a href="view_patient_profiles_staff.php">View Patient Profiles</a></li>
            <li><a href="manage_patients_staff.php">Manage Patient Profiles</a></li>
            <li><a href="manage_appointments_staff.php">Manage Appointments</a></li>
            <li><a href="view_medical_records_staff.php">View Medical Records</a></li>
        </ul>

        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
