<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PJ & Associates - Leading Architecture & Interior Design Consultancy. Expert architectural planning, urban concepts, interior design, and project consulting services.">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | PJ & Associates' : 'PJ & Associates - Architecture & Design Consultancy'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader">
            <div class="loader-inner"></div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo" id="nav-logo">
                <div class="logo-icon">
                    <span>PJ</span>
                </div>
                <div class="logo-text">
                    <span class="logo-name">PJ & Associates</span>
                    <span class="logo-tagline">Architecture & Design</span>
                </div>
            </a>

            <ul class="nav-menu" id="nav-menu">
                <li><a href="index.php" class="nav-link <?php echo $currentPage === 'index' ? 'active' : ''; ?>" id="nav-home">Home</a></li>
                <li><a href="about.php" class="nav-link <?php echo $currentPage === 'about' ? 'active' : ''; ?>" id="nav-about">About</a></li>
                <li><a href="team.php" class="nav-link <?php echo $currentPage === 'team' ? 'active' : ''; ?>" id="nav-team">Team</a></li>
                <li><a href="projects.php" class="nav-link <?php echo $currentPage === 'projects' ? 'active' : ''; ?>" id="nav-projects">Projects</a></li>
                <li><a href="services.php" class="nav-link <?php echo $currentPage === 'services' ? 'active' : ''; ?>" id="nav-services">Services</a></li>
                <li><a href="contact.php" class="nav-link <?php echo $currentPage === 'contact' ? 'active' : ''; ?>" id="nav-contact">Contact</a></li>
                <li><a href="appointment.php" class="nav-link nav-cta <?php echo $currentPage === 'appointment' ? 'active' : ''; ?>" id="nav-appointment"><i class="fas fa-calendar-check"></i> Book Appointment</a></li>
            </ul>

            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation">
                <span class="hamburger"></span>
            </button>
        </div>
    </nav>
