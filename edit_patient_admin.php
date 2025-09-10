<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if the patient ID is provided in the query string
if (isset($_GET['id'])) {
    $patient_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Fetch the patient details from the database
    $sql = "SELECT * FROM patients WHERE patient_id = '$patient_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $patient = mysqli_fetch_assoc($result);
    } else {
        $_SESSION['error'] = "Patient not found.";
        header("Location: manage_patients_admin.php");
        exit();
    }
} else {
    $_SESSION['error'] = "No patient ID provided.";
    header("Location: manage_patients_admin.php");
    exit();
}

// Update patient details if form is submitted
if (isset($_POST['update_patient'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Update query to update patient details
    $update_sql = "UPDATE patients SET full_name = '$full_name', email = '$email', phone = '$phone', address = '$address' WHERE patient_id = '$patient_id'";

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['message'] = "Patient record updated successfully.";
        header("Location: manage_patients_admin.php");
        exit();
    } else {
        $_SESSION['error'] = "Error updating patient record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient</title>
    <link rel="stylesheet" href="assets/css/edit_patient_admin.css"> <!-- Assuming you have a styles.css file -->
</head>
<body>
    <div class="container">
        <h2>Edit Patient Details</h2>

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

        <form action="edit_patient_admin.php?id=<?php echo $patient['patient_id']; ?>" method="POST">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required>

            <label for="address">Address:</label>
            <textarea id="address" name="address" required><?php echo htmlspecialchars($patient['address']); ?></textarea>

            <button type="submit" name="update_patient">Update Patient</button>
        </form>

        <a href="manage_patients_admin.php" class="cancel-btn">Cancel</a>
    </div>
</body>
</html>
