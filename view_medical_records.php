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

// Fetch the patient's medical records from the database
$query = "SELECT * FROM medical_records WHERE patient_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);  // Bind the patient ID
$stmt->execute();

// Get the result of the query
$result = $stmt->get_result();
$medical_records = $result->fetch_all(MYSQLI_ASSOC);

// Check if records are available
if (count($medical_records) === 0) {
    $no_records_message = "You have no medical records available.";
} else {
    $no_records_message = "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Records</title>
    <link rel="stylesheet" href="assets/css/view_medical_records.css">
</head>
<body>

    <!-- Header with navigation -->
    <header>
        <nav>
            <ul>
                <li><a href="patient_dashboard.php">Dashboard</a></li>
                <li><a href="edit_profile.php">Edit Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>Your Medical Records</h1>

            <?php if ($no_records_message): ?>
                <p><?php echo $no_records_message; ?></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Record Date</th>
                            <th>Doctor</th>
                            <th>Medical Condition</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($medical_records as $record): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record['record_date']); ?></td>
                                <td><?php echo htmlspecialchars($record['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['medical_condition']); ?></td>
                                <td><?php echo htmlspecialchars($record['notes']); ?></td>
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
