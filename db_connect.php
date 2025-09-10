<?php
// Database connection parameters
$servername = "localhost";
$username = "root"; // phpMyAdmin username
$password = ""; // phpMyAdmin password
$dbname = "care_compass_hospital"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Log the error for debugging or display it
    error_log("Connection failed: " . $conn->connect_error); // Logs to PHP error log
    die("Connection failed: " . $conn->connect_error); // Optionally display a user-friendly message
} else {
    // Optional: You could log successful connection too
    // error_log("Connected successfully to the database.");
}

// Optionally, set the character set to UTF-8 for proper encoding
$conn->set_charset("utf8");

?>
