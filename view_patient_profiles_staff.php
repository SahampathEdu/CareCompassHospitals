<?php
// Include the database connection and functions
include('db_connect.php');
include('functions.php');

// Check if the user is logged in and has the 'staff' role
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

// Fetch the patient ID from the URL query parameter
if (isset($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];
    
    // Fetch the patient's details from the database
    $query = "SELECT * FROM patients WHERE patient_id = :patient_id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);
    $stmt->execute();
    
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$patient) {
        echo "<p>Patient not found.</p>";
        exit();
    }
} else {
    echo "<p>No patient ID provided.</p>";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient Profile</title>
    <link rel="stylesheet" href="assets/css/view_patient_profiles_staff.css">
</head>
<body>

    <!-- Include Navbar -->
    <?php include('navbar.php'); ?>

    <div class="container">
        <h2>Patient Profile: <?php echo htmlspecialchars($patient['full_name']); ?></h2>
        
        <!-- Patient Details Section -->
        <div class="profile-details">
            <h3>Personal Information</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($patient['full_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone']); ?></p>
            <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($patient['address'])); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($patient['dob']); ?></p>
            <p><strong>Gender:</strong> <?php echo htmlspecialchars($patient['gender']); ?></p>
        </div>

        <!-- Medical Records Section -->
        <div class="medical-records">
            <h3>Medical Records</h3>
            <?php
                // Fetch the patient's medical records
                $query = "SELECT * FROM medical_records WHERE patient_id = :patient_id";
                $stmt = $pdo->prepare($query);
                $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);
                $stmt->execute();
                
                $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($records) {
                    echo "<table class='table'>";
                    echo "<thead><tr><th>Date</th><th>Test Type</th><th>Results</th></tr></thead><tbody>";
                    foreach ($records as $record) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($record['test_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($record['test_type']) . "</td>";
                        echo "<td>" . htmlspecialchars($record['results']) . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>No medical records available for this patient.</p>";
                }
            ?>
        </div>

        <!-- Appointment History Section -->
        <div class="appointment-history">
            <h3>Appointment History</h3>
            <?php
                // Fetch the patient's appointment history
                $query = "SELECT * FROM appointments WHERE patient_id = :patient_id ORDER BY appointment_date DESC";
                $stmt = $pdo->prepare($query);
                $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);
                $stmt->execute();
                
                $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if ($appointments) {
                    echo "<table class='table'>";
                    echo "<thead><tr><th>Appointment Date</th><th>Doctor</th><th>Status</th></tr></thead><tbody>";
                    foreach ($appointments as $appointment) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($appointment['appointment_date']) . "</td>";
                        echo "<td>" . htmlspecialchars($appointment['doctor_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($appointment['status']) . "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<p>No appointment history available for this patient.</p>";
                }
            ?>
        </div>

    </div>

    <!-- Footer -->
    <?php include('footer.php'); ?>

</body>
</html>
