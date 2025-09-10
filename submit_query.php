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

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the submitted data
    $subject = trim($_POST['subject']);
    $query = trim($_POST['query']);

    // Basic validation
    if (empty($subject) || empty($query)) {
        $_SESSION['message'] = "Both subject and query are required.";
        header("Location: submit_query.php");
        exit();
    }

    // Insert the query into the database
    $sql = "INSERT INTO queries (user_id, subject, query, status, created_at) 
            VALUES (:user_id, :subject, :query, 'Pending', NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
    $stmt->bindParam(':query', $query, PDO::PARAM_STR);

    // Execute the statement and check if the query was inserted
    if ($stmt->execute()) {
        $_SESSION['message'] = "Your query has been successfully submitted and is under review.";
    } else {
        $_SESSION['message'] = "There was an error submitting your query. Please try again.";
    }

    // Redirect back to the query submission page
    header("Location: submit_query.php");
    exit();
}
?>

<!-- HTML form for submitting a query -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Query</title>
    <link rel="stylesheet" href="assets/css/submit_query.css">
</head>
<body>

    <!-- Include header or navigation bar -->
    <?php include('header.php'); ?>

    <div class="container">
        <h2>Submit Your Query</h2>

        <!-- Display session message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert">
                <?= $_SESSION['message']; ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Form to submit a query -->
        <form action="submit_query.php" method="POST">
            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="query">Query:</label>
                <textarea id="query" name="query" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Query</button>
        </form>
    </div>

    <!-- Include footer -->
    <?php include('footer.php'); ?>

</body>
</html>
