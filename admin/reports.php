<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$total_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
)['total'];

$total_events = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM events")
)['total'];

$total_bookings = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings")
)['total'];

$total_revenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT IFNULL(SUM(amount),0) AS total FROM payments WHERE status='paid'")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports & Analytics</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="admin-layout">

    <?php include '../includes/admin_sidebar.php'; ?>

    <div class="admin-content">

        <div class="admin-topbar">
            <h4 class="fw-bold">Reports & Analytics</h4>
        </div>

        <div class="container-fluid p-4">

            <div class="row">

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body text-center">
                            <h6>Total Users</h6>
                            <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body text-center">
                            <h6>Total Events</h6>
                            <h2 class="fw-bold"><?php echo $total_events; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body text-center">
                            <h6>Total Bookings</h6>
                            <h2 class="fw-bold"><?php echo $total_bookings; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body text-center">
                            <h6>Total Revenue</h6>
                            <h2 class="fw-bold">
                                ৳<?php echo number_format($total_revenue,2); ?>
                            </h2>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>