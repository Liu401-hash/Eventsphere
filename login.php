<?php
session_start();
include 'includes/db.php';

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND status='active'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($user['role'] == 'organizer') {
                header("Location: organizer/dashboard.php");
            } elseif ($user['role'] == 'staff') {
                header("Location: staff/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No active account found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - EventSphere</title>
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
                            <h2 class="fw-bold">Welcome Back</h2>
                            <p class="text-muted">Login to manage your EventSphere account</p>
                        </div>

                        <?php if ($message != "") { ?>
                            <div class="alert alert-danger">
                                <?php echo $message; ?>
                            </div>
                        <?php } ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary btn-lg w-100">
                                Login
                            </button>
                        </form>

                        <p class="text-center mt-4 mb-0">
                            Don't have an account?
                            <a href="register.php" class="text-decoration-none fw-semibold">Register</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>