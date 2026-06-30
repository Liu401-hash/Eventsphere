<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$bookings = mysqli_query($conn, "
    SELECT bookings.*, events.event_title, events.event_date, events.event_time,
           tickets.ticket_code, tickets.status AS ticket_status
    FROM bookings
    JOIN events ON bookings.event_id = events.id
    JOIN tickets ON tickets.booking_id = bookings.id
    WHERE bookings.user_id='$user_id'
    ORDER BY bookings.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">
        <div>
            <h2 class="fw-bold">My Bookings</h2>
            <p class="text-muted">View your booked tickets.</p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ticket Code</th>
                        <th>Event</th>
                        <th>Date & Time</th>
                        <th>Amount</th>
                        <th>Booking Status</th>
                        <th>Ticket Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($row = mysqli_fetch_assoc($bookings)) { ?>
                        <tr>
                            <td><?php echo $row['ticket_code']; ?></td>
                            <td><?php echo $row['event_title']; ?></td>
                            <td>
                                <?php echo date('d M Y', strtotime($row['event_date'])); ?>
                                <br>
                                <small><?php echo date('h:i A', strtotime($row['event_time'])); ?></small>
                            </td>
                            <td>৳<?php echo number_format($row['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge bg-success">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-primary">
                                    <?php echo $row['ticket_status']; ?>
                                </span>
                            </td>
                            <td>
                             <a href="download_ticket.php?id=<?php echo $row['id']; ?>"
                             class="btn btn-primary btn-sm">
                             Download PDF
                            </a>
                        </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>