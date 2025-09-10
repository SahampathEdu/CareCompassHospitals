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
    $rating = trim($_POST['rating']);
    $feedback = trim($_POST['feedback']);

    // Basic validation
    if (empty($rating) || empty($feedback)) {
        $_SESSION['message'] = "Both rating and feedback are required.";
        header("Location: feedback.php");
        exit();
    }

    // Insert the feedback into the database
    $sql = "INSERT INTO feedback (user_id, rating, feedback, created_at) 
            VALUES (:user_id, :rating, :feedback, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
    $stmt->bindParam(':feedback', $feedback, PDO::PARAM_STR);

    // Execute the statement and check if the feedback was inserted
    if ($stmt->execute()) {
        $_SESSION['message'] = "Your feedback has been successfully submitted.";
    } else {
        $_SESSION['message'] = "There was an error submitting your feedback. Please try again.";
    }

    // Redirect back to the feedback page
    header("Location: feedback.php");
    exit();
}
?>

<!-- HTML form for submitting feedback -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="assets/css/feedback.css">
</head>
<body>

    <!-- Include header or navigation bar -->
    <?php include('header.php'); ?>

    <div class="container">
        <h2>Submit Your Feedback</h2>

        <!-- Display session message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert">
                <?= $_SESSION['message']; ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Form to submit feedback -->
        <form action="feedback.php" method="POST">
            <div class="form-group">
                <label for="rating">Rating (1-5):</label>
                <input type="number" id="rating" name="rating" class="form-control" min="1" max="5" required>
            </div>

            <div class="form-group">
                <label for="feedback">Feedback:</label>
                <textarea id="feedback" name="feedback" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Feedback</button>
        </form>
    </div>

    <!-- Include footer -->
    <?php include('footer.php'); ?>

</body>
</html>
