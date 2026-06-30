<?php
include '../includes/auth.php';

if ($_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Dashboard - EventSphere</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold">Customer Dashboard</h2>
    <p class="text-muted">Welcome to EventSphere ticket booking platform.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5>Browse Events</h5>
                    <p class="text-muted">Find and book upcoming events.</p>
                    <a href="events.php" class="btn btn-primary">View Events</a>
                </div>
            </div>
            <div class="card shadow border-0 rounded-4 mt-4">
            <div class="card-body">
            <h4>My Bookings</h4>
            <p>View all your booked tickets.</p>

            <a href="my_bookings.php" class="btn btn-success">
            View Bookings
            </a>
           </div>
         </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

</body>
</html>