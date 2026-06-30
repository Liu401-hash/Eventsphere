<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/* Update Event Status */
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE events SET status='approved' WHERE id='$id'");
    header("Location: events.php");
    exit();
}

if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE events SET status='rejected' WHERE id='$id'");
    header("Location: events.php");
    exit();
}

$events = mysqli_query($conn, "
    SELECT events.*, categories.category_name, users.full_name AS organizer_name
    FROM events
    JOIN categories ON events.category_id = categories.id
    JOIN users ON events.organizer_id = users.id
    ORDER BY events.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Events</title>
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
                <h5 class="mb-0 fw-bold">Manage Events</h5>
                <small class="text-muted">Approve or reject organizer submitted events</small>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Events</h4>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Event</th>
                                    <th>Organizer</th>
                                    <th>Category</th>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Price</th>
                                    <th>Seats</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php while($row = mysqli_fetch_assoc($events)) { ?>

                                <tr>
                                    <td><?php echo $row['id']; ?></td>

                                    <td>
                                        <b><?php echo $row['event_title']; ?></b>
                                    </td>

                                    <td><?php echo $row['organizer_name']; ?></td>

                                    <td><?php echo $row['category_name']; ?></td>

                                    <td>
                                        <?php echo date('d M Y', strtotime($row['event_date'])); ?>
                                        <br>
                                        <small><?php echo date('h:i A', strtotime($row['event_time'])); ?></small>
                                    </td>

                                    <td><?php echo $row['venue']; ?></td>

                                    <td>৳<?php echo number_format($row['ticket_price'], 2); ?></td>

                                    <td><?php echo $row['total_seats']; ?></td>

                                    <td>
                                        <?php if ($row['status'] == 'pending') { ?>
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        <?php } elseif ($row['status'] == 'approved') { ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php } elseif ($row['status'] == 'rejected') { ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php } else { ?>
                                            <span class="badge bg-secondary"><?php echo $row['status']; ?></span>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <?php if ($row['status'] == 'pending') { ?>
                                            <a href="events.php?approve=<?php echo $row['id']; ?>"
                                               class="btn btn-sm btn-success">
                                                Approve
                                            </a>

                                            <a href="events.php?reject=<?php echo $row['id']; ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to reject this event?');">
                                                Reject
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-muted">No action</span>
                                        <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>