<?php
include 'includes/db.php';

$message = "";

if (isset($_POST['register'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $check_email = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($result) > 0) {
        $message = "Email already exists!";
    } else {
        $sql = "INSERT INTO users (full_name, email, phone, password, role)
                VALUES ('$full_name', '$email', '$phone', '$hashed_password', 'customer')";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful!";
        } else {
            $message = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - EventSphere</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="auth-wrapper d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Create Account</h2>
                            <p class="text-muted">Join EventSphere and book smart tickets</p>
                        </div>

                        <?php if ($message != "") { ?>
                            <div class="alert alert-info">
                                <?php echo $message; ?>
                            </div>
                        <?php } ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-lg" placeholder="Enter your full name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control form-control-lg" placeholder="Enter phone number">
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Create password" required>
                            </div>

                            <button type="submit" name="register" class="btn btn-primary btn-lg w-100">
                                Register
                            </button>
                        </form>

                        <p class="text-center mt-4 mb-0">
                            Already have an account?
                            <a href="login.php" class="text-decoration-none fw-semibold">Login</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>