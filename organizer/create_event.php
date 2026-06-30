<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] != 'organizer') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$organizer_id = $_SESSION['user_id'];

$categories = mysqli_query($conn, "SELECT * FROM categories WHERE status='active' ORDER BY category_name ASC");

if (isset($_POST['create_event'])) {
    $category_id = $_POST['category_id'];
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $event_description = mysqli_real_escape_string($conn, $_POST['event_description']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $ticket_price = $_POST['ticket_price'];
    $total_seats = $_POST['total_seats'];

    $banner_image = "";

    if (!empty($_FILES['banner_image']['name'])) {
        $image_name = time() . "_" . $_FILES['banner_image']['name'];
        $target_path = "../uploads/" . $image_name;

        move_uploaded_file($_FILES['banner_image']['tmp_name'], $target_path);

        $banner_image = $image_name;
    }

    $insert = "INSERT INTO events 
    (organizer_id, category_id, event_title, event_description, venue, event_date, event_time, ticket_price, total_seats, banner_image)
    VALUES 
    ('$organizer_id', '$category_id', '$event_title', '$event_description', '$venue', '$event_date', '$event_time', '$ticket_price', '$total_seats', '$banner_image')";

    if (mysqli_query($conn, $insert)) {
        $event_id = mysqli_insert_id($conn);

        for ($i = 1; $i <= $total_seats; $i++) {
            $seat_number = "A" . $i;
            mysqli_query($conn, "INSERT INTO seats(event_id, seat_number) VALUES('$event_id', '$seat_number')");
        }

        $message = "Event created successfully and sent for admin approval.";
    } else {
        $message = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Event</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Create New Event</h2>
            <p class="text-muted">Submit your event for admin approval.</p>
        </div>

        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </div>

    <?php if ($message != "") { ?>
        <div class="alert alert-info">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">

            <form method="POST" enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Event Title</label>
                        <input type="text" name="event_title" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>

                            <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo $cat['category_name']; ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Event Description</label>
                        <textarea name="event_description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Venue</label>
                        <input type="text" name="venue" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date" class="form-control" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Event Time</label>
                        <input type="time" name="event_time" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ticket Price</label>
                        <input type="number" name="ticket_price" class="form-control" min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Seats</label>
                        <input type="number" name="total_seats" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Event Banner</label>
                        <input type="file" name="banner_image" class="form-control">
                    </div>

                    <div class="col-md-12">
                        <button type="submit" name="create_event" class="btn btn-primary">
                            Create Event
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>

</body>
</html>