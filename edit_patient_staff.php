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

// Check if the patient_id is provided in the URL
if (isset($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];

    // Fetch patient details from the database
    $query = "SELECT * FROM users WHERE user_id = :patient_id AND role = 'patient'";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);
    $stmt->execute();

    // Check if the patient exists
    if ($stmt->rowCount() == 1) {
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $_SESSION['message'] = 'Patient not found.';
        header("Location: manage_patients_staff.php");
        exit();
    }
} else {
    $_SESSION['message'] = 'No patient ID provided.';
    header("Location: manage_patients_staff.php");
    exit();
}

// Check if the form is submitted to update the patient details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the updated values from the form
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Validate the input (you can add more validation here)
    if (empty($full_name) || empty($email) || empty($phone)) {
        $_SESSION['message'] = 'All fields are required.';
    } else {
        // Update the patient's details in the database
        $query = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone, address = :address WHERE user_id = :patient_id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':patient_id', $patient_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $_SESSION['message'] = 'Patient details updated successfully.';
        } else {
            $_SESSION['message'] = 'Failed to update patient details.';
        }

        // Redirect to the manage patients page
        header("Location: manage_patients_staff.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient - Staff</title>
    <link rel="stylesheet" href="assets/css/edit_patient_staff.css"> <!-- Your CSS file -->
</head>
<body>

<div class="container">
    <h1>Edit Patient Details</h1>

    <?php
    // Display success or error messages if set
    if (isset($_SESSION['message'])) {
        echo '<div class="alert">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
    }
    ?>

    <!-- Patient Edit Form -->
    <form action="edit_patient_staff.php?patient_id=<?php echo htmlspecialchars($patient['user_id']); ?>" method="POST">
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($patient['address']); ?></textarea>
        </div>
        <button type="submit" class="btn-submit">Update Details</button>
    </form>

    <a href="manage_patients_staff.php" class="btn-back">Back to Manage Patients</a>
</div>

</body>
</html>
