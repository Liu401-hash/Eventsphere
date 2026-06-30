<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['event_id'])) {
    header("Location: events.php");
    exit();
}

$event_id = $_GET['event_id'];
$user_id = $_SESSION['user_id'];

$event_query = mysqli_query($conn, "
    SELECT events.*, categories.category_name 
    FROM events
    JOIN categories ON events.category_id = categories.id
    WHERE events.id='$event_id' AND events.status='approved'
");

$event = mysqli_fetch_assoc($event_query);

if (!$event) {
    header("Location: events.php");
    exit();
}

$message = "";

if (isset($_POST['book_ticket'])) {
    $total_amount = $event['ticket_price'];

    $booking_sql = "INSERT INTO bookings(user_id, event_id, total_amount, status)
                    VALUES('$user_id', '$event_id', '$total_amount', 'confirmed')";

    if (mysqli_query($conn, $booking_sql)) {
        $booking_id = mysqli_insert_id($conn);
        $ticket_code = "EVT-" . time() . "-" . $booking_id;

        $seat_insert = "INSERT INTO seats(event_id, seat_number, status)
                VALUES('$event_id', 'GENERAL', 'booked')";

            mysqli_query($conn, $seat_insert);

             $seat_id = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO tickets(booking_id, seat_id, ticket_code, status)
                     VALUES('$booking_id', '$seat_id', '$ticket_code', 'valid')");

        mysqli_query($conn, "INSERT INTO payments(booking_id, amount, status)
                             VALUES('$booking_id', '$total_amount', 'paid')");

        $message = "Ticket booked successfully! Your Ticket Code: " . $ticket_code;
    } else {
        $message = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

    <a href="events.php" class="btn btn-secondary mb-4">Back</a>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">

            <h2 class="fw-bold"><?php echo $event['event_title']; ?></h2>

            <span class="badge bg-primary mb-3">
                <?php echo $event['category_name']; ?>
            </span>

            <p><?php echo $event['event_description']; ?></p>

            <hr>

            <p><b>Date:</b> <?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
            <p><b>Time:</b> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
            <p><b>Venue:</b> <?php echo $event['venue']; ?></p>
            <p><b>Ticket Price:</b> ৳<?php echo number_format($event['ticket_price'], 2); ?></p>

            <?php if ($message != "") { ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
            <?php } ?>

            <form method="POST">
                <button name="book_ticket" class="btn btn-primary">
                    Confirm Booking
                </button>
            </form>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>