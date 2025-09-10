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

// Check if the patient_id is provided
if (isset($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];

    // Fetch the medical records for the specific patient
    $query = "SELECT * FROM medical_records WHERE patient_id = :patient_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id);
    $stmt->execute();

    // Fetch patient details
    $patient_query = "SELECT full_name, email, phone FROM users WHERE user_id = :patient_id";
    $patient_stmt = $pdo->prepare($patient_query);
    $patient_stmt->bindParam(':patient_id', $patient_id);
    $patient_stmt->execute();
    $patient = $patient_stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the patient exists
    if (!$patient) {
        $_SESSION['message'] = "Patient not found.";
        header("Location: manage_patients_staff.php");
        exit();
    }
} else {
    $_SESSION['message'] = "Invalid patient ID.";
    header("Location: manage_patients_staff.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - <?php echo htmlspecialchars($patient['full_name']); ?></title>
    <link rel="stylesheet" href="assets/css/view_medical_records_staff.css"> <!-- Your CSS file -->
</head>
<body>

    <div class="container">
        <h1>Medical Records for <?php echo htmlspecialchars($patient['full_name']); ?></h1>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        ?>

        <div class="patient-details">
            <h2>Patient Details</h2>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone']); ?></p>
        </div>

        <h2>Medical Records</h2>
        <?php
        // Display the medical records for the patient
        if ($stmt->rowCount() > 0) {
            echo '<table>';
            echo '<thead>';
            echo '<tr><th>Record ID</th><th>Date</th><th>Description</th><th>Doctor</th></tr>';
            echo '</thead><tbody>';

            while ($record = $stmt->fetch(PDO::FETCH_ASSOC)) {
                // Get doctor details for the medical record
                $doctor_query = "SELECT full_name FROM users WHERE user_id = :doctor_id";
                $doctor_stmt = $pdo->prepare($doctor_query);
                $doctor_stmt->bindParam(':doctor_id', $record['doctor_id']);
                $doctor_stmt->execute();
                $doctor = $doctor_stmt->fetch(PDO::FETCH_ASSOC);

                echo '<tr>';
                echo '<td>' . htmlspecialchars($record['record_id']) . '</td>';
                echo '<td>' . htmlspecialchars($record['date']) . '</td>';
                echo '<td>' . htmlspecialchars($record['description']) . '</td>';
                echo '<td>' . ($doctor ? htmlspecialchars($doctor['full_name']) : 'N/A') . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
        } else {
            echo '<p>No medical records found for this patient.</p>';
        }
        ?>

        <a href="manage_patients_staff.php" class="btn-back">Back to Patients</a>
    </div>

</body>
</html>
