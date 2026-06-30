<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require '../includes/db.php';
require '../vendor/autoload.php';

use Dompdf\Dompdf;

$user_id = $_SESSION['user_id'];
$ticket_id = intval($_GET['id']);

$query = mysqli_query($conn, "
    SELECT 
        tickets.ticket_code,
        tickets.status AS ticket_status,
        bookings.total_amount,
        bookings.status AS booking_status,
        events.event_title,
        events.event_date,
        events.event_time,
        events.venue,
        users.full_name
    FROM tickets
    JOIN bookings ON tickets.booking_id = bookings.id
    JOIN events ON bookings.event_id = events.id
    JOIN users ON bookings.user_id = users.id
    WHERE tickets.id = '$ticket_id'
    AND bookings.user_id = '$user_id'
");

$ticket = mysqli_fetch_assoc($query);

if (!$ticket) {
    die("Invalid Ticket");
}

$html = '
<h1 style="text-align:center;">EventSphere E-Ticket</h1>
<hr>

<h2>'.$ticket['event_title'].'</h2>

<p><strong>Ticket Code:</strong> '.$ticket['ticket_code'].'</p>
<p><strong>Customer:</strong> '.$ticket['full_name'].'</p>
<p><strong>Date:</strong> '.$ticket['event_date'].'</p>
<p><strong>Time:</strong> '.$ticket['event_time'].'</p>
<p><strong>Venue:</strong> '.$ticket['venue'].'</p>
<p><strong>Amount:</strong> BDT '.number_format($ticket['total_amount'], 2).'</p>
<p><strong>Booking Status:</strong> '.ucfirst($ticket['booking_status']).'</p>
<p><strong>Ticket Status:</strong> '.ucfirst($ticket['ticket_status']).'</p>

<br><br>
<p style="text-align:center;">Thank you for booking with EventSphere</p>
';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream(
    "ticket-".$ticket['ticket_code'].".pdf",
    ["Attachment" => true]
);

exit();
?>