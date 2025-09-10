<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if the doctor ID is provided in the URL
if (!isset($_GET['id'])) {
    header("Location: manage_doctors_admin.php");
    exit();
}

// Fetch the doctor details from the database
$doctor_id = $_GET['id'];
$doctor = get_doctor_by_id($doctor_id);

// If the doctor does not exist, redirect to manage doctors page
if (!$doctor) {
    header("Location: manage_doctors_admin.php");
    exit();
}

// Update doctor information if the form is submitted
if (isset($_POST['update_doctor'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialty = $_POST['specialty'];
    $qualification = $_POST['qualification'];
    $contact_info = $_POST['contact_info'];

    // Update doctor in the database
    update_doctor($doctor_id, $full_name, $email, $phone, $specialty, $qualification, $contact_info);
    header("Location: manage_doctors_admin.php"); // Redirect to manage doctors after updating
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Doctor - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/edit_doctor_admin.css">
</head>
<body>
    <div class="container">
        <h2>Edit Doctor</h2>
        <p>Update the details of the doctor below.</p>

        <!-- Edit Doctor Form -->
        <form action="edit_doctor_admin.php?id=<?php echo $doctor['doctor_id']; ?>" method="POST">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($doctor['full_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($doctor['email']); ?>" required>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($doctor['phone']); ?>" required>

            <label for="specialty">Specialty:</label>
            <input type="text" name="specialty" id="specialty" value="<?php echo htmlspecialchars($doctor['specialty']); ?>" required>

            <label for="qualification">Qualification:</label>
            <input type="text" name="qualification" id="qualification" value="<?php echo htmlspecialchars($doctor['qualification']); ?>" required>

            <label for="contact_info">Contact Information:</label>
            <textarea name="contact_info" id="contact_info" required><?php echo htmlspecialchars($doctor['contact_info']); ?></textarea>

            <button type="submit" name="update_doctor">Update Doctor</button>
        </form>

        <a href="manage_doctors_admin.php">Back to Manage Doctors</a>
    </div>
</body>
</html>
