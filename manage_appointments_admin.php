<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all appointments from the database
$sql = "SELECT a.appointment_id, p.full_name AS patient_name, d.full_name AS doctor_name, a.appointment_date, a.appointment_time, a.status 
        FROM appointments a 
        JOIN users p ON a.patient_id = p.user_id  -- Change to 'users' table
        JOIN doctors d ON a.doctor_id = d.doctor_id 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = mysqli_query($conn, $sql);

if (isset($_GET['delete'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_GET['delete']);

    // Delete the appointment from the database
    $delete_sql = "DELETE FROM appointments WHERE appointment_id = '$appointment_id'";
    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['message'] = "Appointment deleted successfully.";
        header("Location: manage_appointments_admin.php");
        exit();
    } else {
        $_SESSION['error'] = "Error deleting appointment: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="assets/css/manage_appointments_admin.css"> <!-- Assuming you have a styles.css file -->
</head>
<body>
    <div class="container">
        <h2>Manage Appointments</h2>

        <?php
        if (isset($_SESSION['error'])) {
            echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['message'])) {
            echo '<div class="success-message">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Doctor Name</th>
                    <th>Appointment Date</th>
                    <th>Appointment Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($appointment = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($appointment['patient_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($appointment['doctor_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($appointment['appointment_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($appointment['appointment_time']) . '</td>';
                        echo '<td>' . htmlspecialchars($appointment['status']) . '</td>';
                        echo '<td>';
                        echo '<a href="manage_appointments_admin.php?delete=' . $appointment['appointment_id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this appointment?\')">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="6">No appointments found.</td></tr>';
                }
                ?>
            </tbody>
        </table>

        <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>
