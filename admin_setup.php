<?php
// Include the database connection
include('db_connect.php');

// Admin credentials
$username = 'admin@carecompass.com';
$password = 'admin123';
$role = 'admin';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL query to insert admin user
$query = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";

// Prepare the statement
$stmt = $conn->prepare($query);

// Check for errors
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

// Bind parameters and execute
$stmt->bind_param("sss", $username, $hashed_password, $role);

// Execute the statement
if ($stmt->execute()) {
    echo "Admin user added successfully.";
} else {
    echo "Error adding admin user: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
