
<?php
require_once "config/database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarePoint Hospital | Appointment System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            CarePoint Hospital
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#services">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="authentication/login.php"
                       class="btn btn-light text-primary fw-semibold">
                        Login
                    </a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="authentication/register.php"
                       class="btn btn-outline-light fw-semibold">
                        Register
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark mb-3">
                    Welcome to CarePoint Hospital
                </span>

                <h1 class="display-4 fw-bold text-dark">
                    Your Health, <br>
                    Our Priority.
                </h1>

                <p class="lead text-secondary mt-3">
                    Quality healthcare made simple. Find experienced
                    doctors and book your hospital appointments online
                    with ease.
                </p>

                <div class="mt-4">
                    <a href="authentication/register.php"
                       class="btn btn-primary btn-lg me-2">
                        Book Appointment
                    </a>

                    <a href="#services"
                       class="btn btn-outline-primary btn-lg">
                        Explore Services
                    </a>
                </div>
            </div>

            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <div class="hero-card shadow">
                    <div class="display-1">🏥</div>
                    <h3 class="fw-bold mt-3">CarePoint Hospital</h3>
                    <p class="text-secondary">
                        Caring for you, every day.
                    </p>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <h4 class="text-primary fw-bold">24/7</h4>
                            <small>Patient Care</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-primary fw-bold">Expert</h4>
                            <small>Doctors</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5" id="about">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">About Our Hospital</h2>
            <p class="text-secondary">
                Providing trusted healthcare with compassion.
            </p>
        </div>

        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="fw-bold text-primary">
                    Healthcare You Can Trust
                </h3>
                <p class="text-secondary">
                    CarePoint Hospital is designed to make healthcare
                    accessible and convenient. Our appointment
                    management system helps patients connect with
                    doctors and manage their appointments online.
                </p>
                <p class="text-secondary">
                    Our goal is to provide a simple, secure and
                    user-friendly healthcare experience.
                </p>
            </div>

            <div class="col-lg-6 text-center">
                <div class="about-card">
                    <div class="display-2">🩺</div>
                    <h4 class="fw-bold mt-3">Professional Medical Care</h4>
                    <p class="text-secondary mb-0">
                        Patient-focused services and convenient
                        appointment scheduling.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-5 bg-light" id="services">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
            <p class="text-secondary">
                Healthcare services for your well-being.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="service-card">
                    <div class="display-5 mb-3">👨‍⚕️</div>
                    <h5 class="fw-bold">Expert Doctors</h5>
                    <p class="text-secondary">
                        Connect with qualified doctors from different
                        medical specializations.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="display-5 mb-3">📅</div>
                    <h5 class="fw-bold">Online Appointments</h5>
                    <p class="text-secondary">
                        Book and manage your appointments conveniently
                        through our online system.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="display-5 mb-3">❤️</div>
                    <h5 class="fw-bold">Patient Care</h5>
                    <p class="text-secondary">
                        Access your appointment information and
                        stay updated on appointment status.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5" id="contact">
    <div class="container text-center">
        <h2 class="fw-bold">Get In Touch</h2>
        <p class="text-secondary">
            Have questions? We are here to help.
        </p>
        <p class="mb-1">
            <strong>Email:</strong> info@carepoint.example
        </p>
        <p>
            <strong>Phone:</strong> +91 98765 43210
        </p>
        <a href="authentication/register.php"
           class="btn btn-primary">
            Get Started
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
    <div class="container">
        <h5 class="fw-bold">CarePoint Hospital</h5>
        <p class="text-light mb-2">
            Your Health, Our Priority.
        </p>
        <small>
            &copy; <?php echo date("Y"); ?>
            CarePoint Hospital. All Rights Reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
