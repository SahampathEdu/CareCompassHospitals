<?php
// Include the database connection and functions
include('db_connect.php');
include('functions.php');

// Start the session
session_start();

// Check if the user is logged in as a patient
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

// Get the logged-in patient's user ID
$user_id = $_SESSION['user_id'];

// Initialize variables for profile data
$full_name = $email = $phone = $address = '';
$error_message = '';
$success_message = '';

// Fetch the current profile data from the database
$query = "SELECT * FROM users WHERE user_id = ? AND role = 'patient'";
$stmt = $conn->prepare($query); // Use MySQLi prepare
$stmt->bind_param("i", $user_id); // Bind the user_id
$stmt->execute();
$result = $stmt->get_result(); // Get the result

// If user exists, fetch data
if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $full_name = $user['full_name'];
    $email = $user['email'];
    $phone = $user['phone'];
    $address = $user['address'];
}

// Update the profile if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate form data
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check if the email already exists in the database (excluding the current user)
    if (is_email_taken($email, $user_id)) {
        $error_message = "The email address is already taken.";
    } else {
        // Update the profile in the database
        $query = "UPDATE users SET full_name = ?, email = ?, phone = ?, address = ? WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $user_id); // Bind the parameters

        if ($stmt->execute()) {
            $success_message = "Your profile has been updated successfully.";
        } else {
            $error_message = "There was an error updating your profile. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="assets/css/edit_profile.css">
</head>
<body>
    <div class="container">
        <h2>Edit Profile</h2>
        
        <!-- Display success or error messages -->
        <?php if ($success_message): ?>
            <div class="success-message"><?= $success_message ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="error-message"><?= $error_message ?></div>
        <?php endif; ?>
        
        <!-- Profile edit form -->
        <form action="edit_profile.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name:</label>
                <input type="text" name="full_name" id="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($phone) ?>" required>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <textarea name="address" id="address" required><?= htmlspecialchars($address) ?></textarea>
            </div>

            <div class="form-group">
                <button type="submit">Update Profile</button>
            </div>
        </form>

        <a href="patient_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
