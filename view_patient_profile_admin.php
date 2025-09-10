<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if the patient ID is provided in the URL
if (!isset($_GET['id'])) {
    header("Location: manage_patients_admin.php");
    exit();
}

// Fetch the patient details from the database
$patient_id = $_GET['id'];
$patient = get_patient_by_id($patient_id);

// If the patient does not exist, redirect to manage patients page
if (!$patient) {
    header("Location: manage_patients_admin.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient Profile - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/view_patient_profile_admin.css">
</head>
<body>
    <div class="container">
        <h2>Patient Profile</h2>
        <p>Details of the patient are listed below.</p>

        <table>
            <tr>
                <th>Full Name</th>
                <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($patient['email']); ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?php echo htmlspecialchars($patient['phone']); ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo htmlspecialchars($patient['address']); ?></td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?php echo htmlspecialchars($patient['dob']); ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?php echo htmlspecialchars($patient['gender']); ?></td>
            </tr>
            <tr>
                <th>Medical History</th>
                <td><?php echo htmlspecialchars($patient['medical_history']); ?></td>
            </tr>
        </table>

        <h3>Medical Records</h3>
        <table>
            <thead>
                <tr>
                    <th>Test Name</th>
                    <th>Date</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Fetch medical records for the patient
                    $records = get_patient_medical_records($patient_id);
                    if ($records) {
                        foreach ($records as $record) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($record['test_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($record['test_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($record['result']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>No medical records found.</td></tr>";
                    }
                ?>
            </tbody>
        </table>

        <a href="manage_patients_admin.php">Back to Manage Patients</a>
    </div>
</body>
</html>
