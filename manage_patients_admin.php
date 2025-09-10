<?php
session_start();
include('functions.php');

// Ensure the user is logged in and has an admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all patients from the database
$patients = get_all_patients();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/manage_patients_admin.css">
</head>
<body>
    <div class="container">
        <h2>Manage Patients</h2>
        <p>Here you can view and manage patient profiles.</p>

        <!-- Search Bar -->
        <form method="GET" action="manage_patients_admin.php">
            <input type="text" name="search" placeholder="Search by name or email" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if ($patients) {
                        foreach ($patients as $patient) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($patient['full_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($patient['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($patient['phone']) . "</td>";
                            echo "<td>
                                    <a href='view_patient_profile_admin.php?id=" . $patient['user_id'] . "'>View</a> | 
                                    <a href='edit_patient_admin.php?id=" . $patient['user_id'] . "'>Edit</a> | 
                                    <a href='delete_patient_admin.php?id=" . $patient['user_id'] . "'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No patients found.</td></tr>";
                    }
                ?>
            </tbody>
        </table>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
