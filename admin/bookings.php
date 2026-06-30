<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$bookings = mysqli_query($conn, "
    SELECT 
        bookings.id AS booking_id,
        bookings.total_amount,
        bookings.status AS booking_status,
        bookings.booking_date,
        users.full_name AS customer_name,
        users.email AS customer_email,
        events.event_title,
        events.event_date,
        events.event_time,
        tickets.ticket_code,
        tickets.status AS ticket_status
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN events ON bookings.event_id = events.id
    JOIN tickets ON tickets.booking_id = bookings.id
    ORDER BY bookings.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Management</title>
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
                <h5 class="mb-0 fw-bold">Booking Management</h5>
                <small class="text-muted">View all customer ticket bookings</small>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Bookings</h4>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Ticket Code</th>
                                    <th>Customer</th>
                                    <th>Event</th>
                                    <th>Date & Time</th>
                                    <th>Amount</th>
                                    <th>Booking Status</th>
                                    <th>Ticket Status</th>
                                    <th>Booked At</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (mysqli_num_rows($bookings) == 0) { ?>
                            <tr>
                                 <td colspan="7" class="text-center text-muted py-4">
                                 No bookings found.
                                     </td>
                            </tr>
                        <?php } ?>
                                <?php while($row = mysqli_fetch_assoc($bookings)) { ?>
                                    <tr>
                                        <td>#<?php echo $row['booking_id']; ?></td>

                                        <td>
                                            <strong><?php echo $row['ticket_code']; ?></strong>
                                        </td>

                                        <td>
                                            <?php echo $row['customer_name']; ?>
                                            <br>
                                            <small class="text-muted"><?php echo $row['customer_email']; ?></small>
                                        </td>

                                        <td><?php echo $row['event_title']; ?></td>

                                        <td>
                                            <?php echo date('d M Y', strtotime($row['event_date'])); ?>
                                            <br>
                                            <small><?php echo date('h:i A', strtotime($row['event_time'])); ?></small>
                                        </td>

                                        <td>৳<?php echo number_format($row['total_amount'], 2); ?></td>

                                        <td>
                                            <span class="badge bg-success">
                                                <?php echo $row['booking_status']; ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo $row['ticket_status']; ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php echo date('d M Y h:i A', strtotime($row['booking_date'])); ?>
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