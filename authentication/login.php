<?php
session_start();
require_once "../config/database.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $error = "Please enter email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        try {
            $sql = "SELECT id, name, email, password, role
                    FROM users
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $conn->prepare($sql);
            $stmt->execute([":email" => $email]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password"])) {

                // Allow patient login only on this page
                if ($user["role"] !== "patient") {
                    $error = "Please use the correct login page for your account.";
                } else {

                    // Prevent session fixation
                    session_regenerate_id(true);

                    // Store patient information in session
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["name"];
                    $_SESSION["user_email"] = $user["email"];
                    $_SESSION["user_role"] = $user["role"];

                    // Redirect to patient dashboard
                    header("Location: ../patient/dashboard.php");
                    exit;
                }

            } else {
                $error = "Invalid email or password.";
            }

        } catch (PDOException $e) {
            $error = "Login failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Login | CarePoint Hospital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

            <div class="col-md-6 col-lg-5">

                <div class="card shadow border-0">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">
                                Patient Login
                            </h2>

                            <p class="text-secondary">
                                Login to your CarePoint account
                            </p>
                        </div>

                        <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="">

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>

                                <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                    value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>

                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter your password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">
                                Login
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Don't have an account?

                                <a href="register.php" class="text-primary fw-bold">
                                    Register Here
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