<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $events = mysqli_query($conn, "
        SELECT events.*, categories.category_name, users.full_name AS organizer_name
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN users ON events.organizer_id = users.id
        WHERE events.status='approved'
        AND (
            events.event_title LIKE '%$search%'
            OR categories.category_name LIKE '%$search%'
            OR events.venue LIKE '%$search%'
        )
        ORDER BY events.event_date ASC
    ");
} else {
    $events = mysqli_query($conn, "
        SELECT events.*, categories.category_name, users.full_name AS organizer_name
        FROM events
        JOIN categories ON events.category_id = categories.id
        JOIN users ON events.organizer_id = users.id
        WHERE events.status='approved'
        ORDER BY events.event_date ASC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Events</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="card shadow border-0 rounded-4 mb-4">
    <div class="card-body">

        <form method="GET">

            <input type="text"
                   name="search"
                   class="form-control mb-2"
                   placeholder="Search Event">

            <button class="btn btn-primary">
                Search
            </button>

        </form>

    </div>
</div>

    <div class="row">

        <?php while($row = mysqli_fetch_assoc($events)) { ?>

        <div class="col-md-4 mb-4">

            <a href="book_ticket.php?event_id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">
                <img src="../uploads/<?php echo $row['banner_image']; ?>"
                     class="card-img-top"
                     style="height:220px; object-fit:cover;">

                <div class="card-body">

                    <span class="badge bg-primary mb-2">
                        <?php echo $row['category_name']; ?>
                    </span>

                    <h5 class="fw-bold">
                        <?php echo $row['event_title']; ?>
                    </h5>

                    <p class="text-muted">
                       <?php echo substr($row['event_description'],0,100); ?>...
                    </p>

                    <hr>

                    <p class="mb-1">
                        📅
                        <?php echo date('d M Y', strtotime($row['event_date'])); ?>
                    </p>

                    <p class="mb-1">
                        🕒
                        <?php echo date('h:i A', strtotime($row['event_time'])); ?>
                    </p>

                    <p class="mb-1">
                        📍
                        <?php echo $row['venue']; ?>
                    </p>

                    <p class="mb-1">
                        👤 Organizer:
                        <?php echo $row['organizer_name']; ?>
                    </p>

                    <h5 class="text-primary mt-3">
                        ৳<?php echo number_format($row['ticket_price'],2); ?>
                    </h5>

                </div>

                <div class="card-footer bg-white border-0">

                    <a href="book_ticket.php?event_id=<?php echo $row['id']; ?>"
                     class="btn btn-primary w-100">
                     Book Ticket
                    </a>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>