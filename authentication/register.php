
<?php
session_start();
require_once "../config/database.php";

$error = "";
$success = "";

$name = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Validate empty fields
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {
        $error = "Please fill in all required fields.";
    }

    // Validate name
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $error = "Name should contain only letters and spaces.";
    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    // Validate phone number if provided
    elseif (!empty($phone) && !preg_match("/^[0-9]{10,15}$/", $phone)) {
        $error = "Phone number must contain 10 to 15 digits.";
    }

    // Validate password
    elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    }

    // Confirm password
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    }

    else {
        try {

            // Check whether email already exists
            $checkEmail = $conn->prepare(
                "SELECT id FROM users WHERE email = :email"
            );

            $checkEmail->execute([
                ":email" => $email
            ]);

            if ($checkEmail->rowCount() > 0) {
                $error = "This email address is already registered.";
            } else {

                // Securely hash password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert patient into database
                $sql = "INSERT INTO users
                        (name, email, password, phone, role)
                        VALUES
                        (:name, :email, :password, :phone, 'patient')";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ":name" => $name,
                    ":email" => $email,
                    ":password" => $hashedPassword,
                    ":phone" => $phone
                ]);

                $success = "Registration successful! You can now login.";

                $name = "";
                $email = "";
                $phone = "";
            }

        } catch (PDOException $e) {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration | CarePoint Hospital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            CarePoint Hospital
        </a>

        <a href="../index.php" class="btn btn-outline-light">
            Back to Home
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card shadow border-0">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">
                            Patient Registration
                        </h2>

                        <p class="text-secondary">
                            Create your CarePoint Hospital account
                        </p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter your full name"
                                value="<?php echo htmlspecialchars($name); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="<?php echo htmlspecialchars($email); ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control"
                                placeholder="Enter 10-digit phone number"
                                value="<?php echo htmlspecialchars($phone); ?>"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password *</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimum 8 characters"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Confirm Password *
                            </label>

                            <input
                                type="password"
                                name="confirm_password"
                                class="form-control"
                                placeholder="Re-enter your password"
                                required
                            >
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 mt-3">
                            Register Account
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0">
                            Already have an account?

                            <a href="login.php"
                               class="text-primary fw-bold">
                                Login Here
                            </a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<footer class="text-center py-3 text-secondary">
    <small>
        &copy; <?php echo date("Y"); ?>
        CarePoint Hospital. All Rights Reserved.
    </small>
</footer>

</body>
</html>
