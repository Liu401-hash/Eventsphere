<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$payments = mysqli_query($conn, "
    SELECT 
        payments.id AS payment_id,
        payments.amount,
        payments.payment_method,
        payments.status AS payment_status,
        payments.payment_date,
        payments.transaction_id,
        bookings.id AS booking_id,
        users.full_name AS customer_name,
        users.email AS customer_email,
        events.event_title,
        tickets.ticket_code
    FROM payments
    JOIN bookings ON payments.booking_id = bookings.id
    JOIN users ON bookings.user_id = users.id
    JOIN events ON bookings.event_id = events.id
    JOIN tickets ON tickets.booking_id = bookings.id
    ORDER BY payments.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Management</title>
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
                <h5 class="mb-0 fw-bold">Payment Management</h5>
                <small class="text-muted">View all ticket payment transactions</small>
            </div>

            <div>
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </div>
        </div>

        <div class="container-fluid p-4">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <h4>All Payments</h4>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>Payment ID</th>
                                    <th>Ticket Code</th>
                                    <th>Customer</th>
                                    <th>Event</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($payments)) { ?>
                                    <tr>
                                        <td>#<?php echo $row['payment_id']; ?></td>

                                        <td>
                                            <strong><?php echo $row['ticket_code']; ?></strong>
                                        </td>

                                        <td>
                                            <?php echo $row['customer_name']; ?>
                                            <br>
                                            <small class="text-muted"><?php echo $row['customer_email']; ?></small>
                                        </td>

                                        <td><?php echo $row['event_title']; ?></td>

                                        <td><?php echo $row['payment_method']; ?></td>

                                        <td>৳<?php echo number_format($row['amount'], 2); ?></td>

                                        <td>
                                            <?php if ($row['payment_status'] == 'paid') { ?>
                                                <span class="badge bg-success">Paid</span>
                                            <?php } elseif ($row['payment_status'] == 'pending') { ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php } elseif ($row['payment_status'] == 'failed') { ?>
                                                <span class="badge bg-danger">Failed</span>
                                            <?php } else { ?>
                                                <span class="badge bg-secondary">
                                                    <?php echo $row['payment_status']; ?>
                                                </span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php echo date('d M Y h:i A', strtotime($row['payment_date'])); ?>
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