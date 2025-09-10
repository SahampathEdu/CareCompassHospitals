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

// Fetch appointments for the logged-in patient
$query = "SELECT a.appointment_id, d.full_name AS doctor_name, a.appointment_date, a.appointment_time, a.status, a.reason
          FROM appointments a
          JOIN doctors d ON a.doctor_id = d.doctor_id
          WHERE a.patient_id = ? 
          ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$stmt = $conn->prepare($query);  // Use $conn instead of $pdo
$stmt->bind_param('i', $user_id);  // Bind the user_id as an integer
$stmt->execute();

$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link rel="stylesheet" href="assets/css/view_appointments.css">
</head>
<body>

    <!-- Header with navigation -->
    <header>
        <nav>
            <ul>
                <li><a href="patient_dashboard.php">Dashboard</a></li>
                <li><a href="edit_profile.php">Edit Profile</a></li>
                <li><a href="view_medical_records.php">View Medical Records</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>Your Appointments</h1>

            <?php if (empty($appointments)): ?>
                <p>You have no upcoming appointments.</p>
            <?php else: ?>
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                                <td>
                                    <?php if ($appointment['status'] == 'Pending'): ?>
                                        <a href="cancel_appointment.php?appointment_id=<?php echo $appointment['appointment_id']; ?>">Cancel</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Care Compass Hospitals</p>
    </footer>

</body>
</html>
