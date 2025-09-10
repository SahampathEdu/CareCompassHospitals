<?php
// Include the database connection file
include('db_connect.php');

// Example function to get user by email
function get_user_by_email($email) {
    global $conn;
    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Check if the email is already taken
function is_email_taken($email, $user_id) {
    global $conn; // Use the $conn variable from db_connect.php

    // Prepare SQL statement
    $query = "SELECT COUNT(*) FROM users WHERE email = ? AND user_id != ?";
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters and execute
        $stmt->bind_param("si", $email, $user_id); // "s" for string and "i" for integer type
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        // Return true if email is taken (but not by the current user), false otherwise
        return $count > 0;
    } else {
        // Handle error in preparing the statement
        error_log("Failed to prepare the query: " . $conn->error);
        return false;
    }
}

// Function to register a user (patient)
function register_user($full_name, $email, $hashed_password, $phone, $address, $role) {
    global $conn; // Use the $conn variable from db_connect.php

    // Prepare SQL statement to insert the new user into the users table
    $query = "INSERT INTO users (full_name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)";
    if ($stmt = $conn->prepare($query)) {
        // Bind parameters and execute
        $stmt->bind_param("ssssss", $full_name, $email, $hashed_password, $phone, $address, $role);
        $stmt->execute();
        $stmt->close();

        // Return true if registration is successful
        return true;
    } else {
        // Handle error in preparing the statement
        error_log("Failed to prepare the query: " . $conn->error);
        return false;
    }
}

// Function to get a user by ID (for profile or other details)
function get_user_by_id($user_id) {
    global $conn;

    // Prepare the SQL query to retrieve the user by ID
    $query = "SELECT * FROM users WHERE user_id = ?";
    
    if ($stmt = $conn->prepare($query)) {
        // Bind the user_id parameter
        $stmt->bind_param("i", $user_id);

        // Execute the statement
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Return the user data if found
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        } else {
            return null; // Return null if no user is found
        }
    } else {
        return null; // Return null if there's an error with the query
    }
}

// Function to update user profile information
function update_user_profile($user_id, $full_name, $email, $phone, $address) {
    global $conn;

    // Prepare the SQL query to update the user details
    $query = "UPDATE users SET full_name = ?, email = ?, phone = ?, address = ? WHERE user_id = ?";

    if ($stmt = $conn->prepare($query)) {
        // Bind the parameters
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $address, $user_id);

        // Execute the query
        if ($stmt->execute()) {
            return true; // Return true if the profile was successfully updated
        } else {
            return false; // Return false if there was an issue updating the profile
        }
    } else {
        return false; // Return false if there's an issue preparing the query
    }
}

// Function to fetch doctors' details (Admin use)
function get_doctors() {
    global $conn;

    // Prepare the SQL query to retrieve doctors
    $query = "SELECT * FROM users WHERE role = 'staff'";

    if ($result = $conn->query($query)) {
        return $result->fetch_all(MYSQLI_ASSOC); // Return the list of doctors
    } else {
        return []; // Return an empty array if no doctors were found
    }
}

// Function to get patients' details (Admin use)
function get_patients() {
    global $conn;

    // Prepare the SQL query to retrieve patients
    $query = "SELECT * FROM users WHERE role = 'patient'";

    if ($result = $conn->query($query)) {
        return $result->fetch_all(MYSQLI_ASSOC); // Return the list of patients
    } else {
        return []; // Return an empty array if no patients were found
    }
}

// Function to add a medical record for a patient
function add_medical_record($user_id, $diagnosis, $treatment, $date) {
    global $conn;

    // Prepare the SQL query to insert the medical record into the database
    $query = "INSERT INTO medical_records (user_id, diagnosis, treatment, date) VALUES (?, ?, ?, ?)";

    if ($stmt = $conn->prepare($query)) {
        // Bind the parameters
        $stmt->bind_param("isss", $user_id, $diagnosis, $treatment, $date);

        // Execute the query
        if ($stmt->execute()) {
            return true; // Return true if the medical record was successfully added
        } else {
            return false; // Return false if there was an issue adding the medical record
        }
    } else {
        return false; // Return false if there's an error preparing the query
    }
}

// Function to get medical records for a patient
function get_medical_records($user_id) {
    global $conn;

    // Prepare the SQL query to retrieve the medical records for a given user
    $query = "SELECT * FROM medical_records WHERE user_id = ?";

    if ($stmt = $conn->prepare($query)) {
        // Bind the user_id parameter
        $stmt->bind_param("i", $user_id);

        // Execute the statement
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Return the medical records if found
        return $result->fetch_all(MYSQLI_ASSOC);
    } else {
        return []; // Return an empty array if no medical records are found
    }
}

// Function to get all doctors
function get_all_doctors() {
    global $conn;
    $sql = "SELECT * FROM doctors";
    $result = mysqli_query($conn, $sql);
    
    $doctors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }
    
    return $doctors;
}

// Function to add a new doctor
function add_doctor($full_name, $email, $phone, $specialty, $qualification, $contact) {
    global $conn;
    $query = "INSERT INTO doctors (full_name, email, phone, specialty, qualification, contact) 
              VALUES ('$full_name', '$email', '$phone', '$specialty', '$qualification', '$contact')";
    return mysqli_query($conn, $query);
}

// Function to delete a doctor
function delete_doctor($doctor_id) {
    global $conn;
    $sql = "DELETE FROM doctors WHERE doctor_id = '$doctor_id'";
    mysqli_query($conn, $sql);
}

// Function to get a doctor by ID
function get_doctor_by_id($doctor_id) {
    global $conn;
    $sql = "SELECT * FROM doctors WHERE doctor_id = '$doctor_id'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    } else {
        return false; // Doctor not found
    }
}

// Function to update doctor information
function update_doctor($doctor_id, $full_name, $email, $phone, $specialty, $qualification, $contact_info) {
    global $conn;
    $sql = "UPDATE doctors 
            SET full_name = '$full_name', email = '$email', phone = '$phone', specialty = '$specialty', qualification = '$qualification', contact_info = '$contact_info'
            WHERE doctor_id = '$doctor_id'";
    mysqli_query($conn, $sql);
}

// Function to get a patient by ID
function get_patient_by_id($patient_id) {
    global $conn;

    // Query to get the patient from users table based on user_id and role 'patient'
    $query = "SELECT * FROM users WHERE user_id = ? AND role = 'patient'";

    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Bind the parameter
        $stmt->bind_param("i", $patient_id);
        // Execute the query
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the patient exists
        if ($result->num_rows > 0) {
            return $result->fetch_assoc(); // Return the patient record
        } else {
            return false; // Patient not found
        }
    } else {
        // Handle errors
        die("Error preparing the query: " . $conn->error);
    }
}

// Function to get a patient's medical records by patient ID
function get_patient_medical_records($patient_id) {
    global $conn;
    $sql = "SELECT * FROM medical_records WHERE patient_id = '$patient_id'";
    $result = mysqli_query($conn, $sql);
    
    $records = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
    }
    return $records;
}

// Function to get all patients
function get_all_patients() {
    global $conn;

    // Query to get all patients
    $query = "SELECT * FROM users WHERE role = 'patient'";

    // Prepare the statement
    if ($stmt = $conn->prepare($query)) {
        // Execute the query
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are any patients
        if ($result->num_rows > 0) {
            return $result->fetch_all(MYSQLI_ASSOC); // Return all patient records
        } else {
            return []; // No patients found
        }
    } else {
        // Handle errors
        die("Error preparing the query: " . $conn->error);
    }
}

?>
