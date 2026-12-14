<?php
session_start();

// Check whether patient is logged in
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "patient"
) {
    header("Location: ../authentication/login.php");
    exit;
}

$name = htmlspecialchars($_SESSION["user_name"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Dashboard | CarePoint Hospital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">
                CarePoint Hospital
            </a>

            <a href="../authentication/logout.php" class="btn btn-light text-danger">
                Logout
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">
                Welcome, <?php echo $name; ?>!
            </h2>

            <p class="text-secondary">
                Welcome to your patient dashboard.
                Manage your hospital appointments from here.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div class="display-5">📅</div>
                        <h5 class="fw-bold mt-3">Book Appointment</h5>
                        <p class="text-secondary">
                            Schedule an appointment with a doctor.
                        </p>
                        <a href="book_appointment.php" class="btn btn-primary">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div class="display-5">📋</div>
                        <h5 class="fw-bold mt-3">My Appointments</h5>
                        <p class="text-secondary">
                            View your appointment history and status.
                        </p>
                        <a href="my_appointments.php" class="btn btn-primary">
                            View Appointments
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div class="display-5">👤</div>
                        <h5 class="fw-bold mt-3">My Profile</h5>
                        <p class="text-secondary">
                            Manage your personal account information.
                        </p>
                        <a href="#" class="btn btn-primary">
                            My Profile
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</body>

</html>