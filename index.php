<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Compass Hospitals</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.php" class="logo">Care Compass Hospitals</a>
        <ul class="menu">
            <li><a href="#services">Services</a></li>
            <li><a href="#contact">Contact</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1>Your Health, Our Priority</h1>
            <p>Providing world-class medical care with top specialists and advanced technology.</p>
            <a href="book_appointment.php" class="btn-primary">Book an Appointment</a>
        </div>
    </header>

    <!-- Services Section -->
    <section id="services" class="services">
        <h2>Our Medical Services</h2>
        <div class="service-cards">
            <div class="card">
                <i class="fas fa-user-md"></i>
                <h3>Doctor Consultation</h3>
                <p>Expert medical advice from certified doctors.</p>
            </div>
            <div class="card">
                <i class="fas fa-hospital-user"></i>
                <h3>Emergency Care</h3>
                <p>24/7 emergency services to save lives.</p>
            </div>
            <div class="card">
                <i class="fas fa-vial"></i>
                <h3>Laboratory Tests</h3>
                <p>Accurate medical tests and diagnostics.</p>
            </div>
            <div class="card">
                <i class="fas fa-heartbeat"></i>
                <h3>Cardiology</h3>
                <p>Advanced heart care with top specialists.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <p>Have any questions? Get in touch with us.</p>
        <p><i class="fas fa-phone"></i> +94 77 123 4567</p>
        <p><i class="fas fa-envelope"></i> contact@carecompass.lk</p>
        <p><i class="fas fa-map-marker-alt"></i> 123, Hospital Road, Colombo, Sri Lanka</p>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> Care Compass Hospitals. All Rights Reserved.</p>
    </footer>

</body>
</html>
