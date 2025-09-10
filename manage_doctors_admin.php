<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all doctors
$doctors = get_all_doctors();

// Add a new doctor (if form is submitted)
if (isset($_POST['add_doctor'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $specialty = $_POST['specialty'];
    $qualification = $_POST['qualification'];
    $contact_info = $_POST['contact'];

    // Add doctor to the database
    add_doctor($full_name, $email, $phone, $specialty, $qualification, $contact_info);
    header("Location: manage_doctors_admin.php"); // Refresh the page after adding
    exit();
}

// Delete doctor (if the delete button is clicked)
if (isset($_GET['delete_id'])) {
    $doctor_id = $_GET['delete_id'];
    delete_doctor($doctor_id);
    header("Location: manage_doctors_admin.php"); // Refresh the page after deleting
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/manage_doctors_admin.css">
</head>
<body>
    <div class="container">
        <h2>Manage Doctors</h2>
        <p>Welcome, Admin! Here you can manage doctor profiles.</p>

        <h3>Add New Doctor</h3>
        <form action="manage_doctors_admin.php" method="POST">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" required>

            <label for="specialty">Specialty:</label>
            <input type="text" name="specialty" id="specialty" required>

            <label for="qualification">Qualification:</label>
            <input type="text" name="qualification" id="qualification" required>

            <label for="contact">Contact Information:</label>
            <textarea name="contact" id="contact" required></textarea>

            <button type="submit" name="add_doctor">Add Doctor</button>
        </form>

        <h3>Doctor List</h3>
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialty</th>
                    <th>Qualification</th>
                    <th>Contact Info</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($doctors)): ?>
                    <?php foreach ($doctors as $doctor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($doctor['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['specialty']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['qualification']); ?></td>
                            <td><?php echo htmlspecialchars($doctor['contact']); ?></td>
                            <td>
                                <a href="edit_doctor_admin.php?id=<?php echo $doctor['doctor_id']; ?>">Edit</a> |
                                <a href="manage_doctors_admin.php?delete_id=<?php echo $doctor['doctor_id']; ?>" onclick="return confirm('Are you sure you want to delete this doctor?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No doctors found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
