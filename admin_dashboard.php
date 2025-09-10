<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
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
    <title>Admin Dashboard - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/admin_dashboard.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, Admin</h2>
        <p>You are logged in as: <?php echo htmlspecialchars($user['full_name']); ?></p>

        <h3>Admin Actions</h3>
        <ul>
            <li><a href="manage_doctors_admin.php">Manage Doctors</a></li>
            <li><a href="manage_patients_admin.php">View Patient Profiles</a></li>
            <li><a href="manage_appointments_admin.php">Manage Appointments</a></li>
            <li><a href="manage_medical_records_admin.php">Manage Medical Records</a></li>
        </ul>

        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
