<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'organizer') {
    header("Location: ../login.php");
    exit();
}

$organizer_id = $_SESSION['user_id'];

$total_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE organizer_id='$organizer_id'"))['total'];

$approved_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE organizer_id='$organizer_id' AND status='approved'"))['total'];

$pending_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM events WHERE organizer_id='$organizer_id' AND status='pending'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Organizer Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

    <h2 class="fw-bold">Organizer Dashboard</h2>
    <p class="text-muted">Create and manage your events.</p>

    <div class="row mt-4">

        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Events</p>
                    <h2 class="fw-bold"><?php echo $total_events; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Approved Events</p>
                    <h2 class="fw-bold"><?php echo $approved_events; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Events</p>
                    <h2 class="fw-bold"><?php echo $pending_events; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <a href="create_event.php" class="btn btn-primary">
        Create New Event
    </a>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>