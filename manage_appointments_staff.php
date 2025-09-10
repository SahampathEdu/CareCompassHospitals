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

// Fetch all appointments for the staff to manage
$query = "SELECT a.appointment_id, a.appointment_date, a.status, p.full_name AS patient_name, d.full_name AS doctor_name 
          FROM appointments a
          JOIN patients p ON a.patient_id = p.patient_id
          JOIN doctors d ON a.doctor_id = d.doctor_id
          ORDER BY a.appointment_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute();
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="assets/css/manage_appointments_staff.css">
</head>
<body>

    <!-- Include Navbar -->
    <?php include('navbar.php'); ?>

    <div class="container">
        <h2>Manage Appointments</h2>

        <!-- Appointment Management Section -->
        <table class="table">
            <thead>
                <tr>
                    <th>Appointment Date</th>
                    <th>Patient Name</th>
                    <th>Doctor Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if ($appointments) {
                        foreach ($appointments as $appointment) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($appointment['appointment_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['patient_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['doctor_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($appointment['status']) . "</td>";
                            echo "<td>";
                            
                            if ($appointment['status'] == 'pending') {
                                echo "<a href='approve_appointment_staff.php?appointment_id=" . $appointment['appointment_id'] . "' class='btn btn-success'>Approve</a> ";
                                echo "<a href='reject_appointment_staff.php?appointment_id=" . $appointment['appointment_id'] . "' class='btn btn-danger'>Reject</a>";
                            } else {
                                echo "<span class='btn btn-disabled'>" . htmlspecialchars($appointment['status']) . "</span>";
                            }

                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No appointments found.</td></tr>";
                    }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

</body>
</html>
