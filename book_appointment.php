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

// Fetch doctors for selection
$query = "SELECT doctor_id, full_name FROM doctors ORDER BY full_name ASC";
$stmt = $conn->prepare($query);  // Use $conn instead of $pdo
$stmt->execute();
$doctors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $doctor_id = $_POST['doctor_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $reason = $_POST['reason'];

    // Validate the inputs
    if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time) || empty($reason)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Insert the appointment into the database
        $query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iisss', $user_id, $doctor_id, $appointment_date, $appointment_time, $reason);

        if ($stmt->execute()) {
            $success_message = "Your appointment has been successfully booked.";
        } else {
            $error_message = "There was an error booking your appointment. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="assets/css/book_appointment.css">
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
            <h1>Book an Appointment</h1>

            <?php if (isset($error_message)): ?>
                <p class="error"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <?php if (isset($success_message)): ?>
                <p class="success"><?php echo $success_message; ?></p>
            <?php endif; ?>

            <form action="book_appointment.php" method="POST">
                <div class="form-group">
                    <label for="doctor_id">Select Doctor:</label>
                    <select name="doctor_id" id="doctor_id" required>
                        <option value="">Select Doctor</option>
                        <?php foreach ($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['doctor_id']; ?>"><?php echo htmlspecialchars($doctor['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="appointment_date">Appointment Date:</label>
                    <input type="date" name="appointment_date" id="appointment_date" required>
                </div>

                <div class="form-group">
                    <label for="appointment_time">Appointment Time:</label>
                    <input type="time" name="appointment_time" id="appointment_time" required>
                </div>

                <div class="form-group">
                    <label for="reason">Reason for Visit:</label>
                    <textarea name="reason" id="reason" rows="4" required></textarea>
                </div>

                <button type="submit">Book Appointment</button>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Care Compass Hospitals</p>
    </footer>

</body>
</html>
