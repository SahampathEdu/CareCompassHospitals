<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all medical records from the database
$sql = "SELECT mr.record_id, p.full_name AS patient_name, mr.created_at AS record_date, 
        mr.diagnosis, mr.prescriptions, mr.lab_results 
        FROM medical_records mr
        JOIN users p ON mr.patient_id = p.user_id  -- Join with 'users' table
        ORDER BY mr.created_at DESC";  // Use 'created_at' instead of 'record_date'

$result = mysqli_query($conn, $sql);

if (isset($_GET['delete'])) {
    $medical_record_id = mysqli_real_escape_string($conn, $_GET['delete']);

    // Delete the medical record from the database
    $delete_sql = "DELETE FROM medical_records WHERE record_id = '$medical_record_id'";  // Use 'record_id' here
    if (mysqli_query($conn, $delete_sql)) {
        $_SESSION['message'] = "Medical record deleted successfully.";
        header("Location: manage_medical_records_admin.php");
        exit();
    } else {
        $_SESSION['error'] = "Error deleting medical record: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medical Records</title>
    <link rel="stylesheet" href="assets/css/manage_medical_records_admin.css"> <!-- Assuming you have a styles.css file -->
</head>
<body>
    <div class="container">
        <h2>Manage Medical Records</h2>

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
                    <th>Record Date</th>
                    <th>Diagnosis</th>
                    <th>Prescriptions</th>
                    <th>Lab Results</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($record = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($record['patient_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($record['record_date']) . '</td>';
                        echo '<td>' . htmlspecialchars($record['diagnosis']) . '</td>';
                        echo '<td>' . htmlspecialchars($record['prescriptions']) . '</td>';
                        echo '<td>' . htmlspecialchars($record['lab_results']) . '</td>';
                        echo '<td>';
                        echo '<a href="manage_medical_records_admin.php?delete=' . $record['record_id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this medical record?\')">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="6">No medical records found.</td></tr>';
                }
                ?>
            </tbody>
        </table>

        <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>

