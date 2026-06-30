<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

$total_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM events"))['total'];

$total_tickets = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tickets"))['total'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) AS total FROM payments WHERE status='paid'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - EventSphere</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-layout">

    <?php include '../includes/admin_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">Admin Panel</h5>
                <small class="text-muted">Smart Event Ticketing Platform</small>
            </div>

            <div>
                <span class="me-3">Welcome, <?php echo $_SESSION['full_name']; ?></span>
                <a href="../logout.php" class="btn btn-primary btn-sm">Logout</a>
            </div>
        </div>

        <div class="container-fluid p-4">

            <h2 class="fw-bold">Dashboard Overview</h2>
            <p class="text-muted">Monitor platform activity and performance.</p>

            <div class="row mt-4">

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Users</p>
                            <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Events</p>
                            <h2 class="fw-bold"><?php echo $total_events; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Tickets</p>
                            <h2 class="fw-bold"><?php echo $total_tickets; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body">
                            <p class="text-muted mb-1">Total Revenue</p>
                            <h2 class="fw-bold">৳<?php echo number_format($total_revenue, 2); ?></h2>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>