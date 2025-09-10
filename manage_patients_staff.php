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

// Fetch all patients from the users table
$query = "SELECT * FROM users WHERE role = 'patient'";
$stmt = $pdo->prepare($query);
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - Staff</title>
    <link rel="stylesheet" href="assets/css/manage_patients_staff.css"> <!-- Your CSS file -->
</head>
<body>

    <div class="container">
        <h1>Manage Patients</h1>

        <?php
        // Display success or error messages if set
        if (isset($_SESSION['message'])) {
            echo '<div class="alert">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (count($patients) > 0) {
                    foreach ($patients as $patient) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($patient['user_id']) . '</td>';
                        echo '<td>' . htmlspecialchars($patient['full_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($patient['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($patient['phone']) . '</td>';
                        echo '<td>';
                        echo '<a href="view_patient_profile_staff.php?patient_id=' . htmlspecialchars($patient['user_id']) . '" class="btn-view">View</a> ';
                        echo '<a href="edit_patient_staff.php?patient_id=' . htmlspecialchars($patient['user_id']) . '" class="btn-edit">Edit</a> ';
                        echo '<a href="delete_patient_staff.php?patient_id=' . htmlspecialchars($patient['user_id']) . '" class="btn-delete">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="5">No patients found.</td></tr>';
                }
                ?>
            </tbody>
        </table>

        <a href="staff_dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>

</body>
</html>
