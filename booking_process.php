<?php
require_once 'db.php';
require_once 'Booking.php';

$presentationBase = "http://127.0.0.1:8081/event-system";

$database = new Database();
$conn = $database->connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$userId = intval($_POST['user_id'] ?? 0);
$eventId = intval($_POST['event_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 0);
$totalPrice = intval($_POST['total_price'] ?? 0);

if ($userId <= 0 || $eventId <= 0 || $quantity <= 0 || $totalPrice <= 0) {
    die("Missing booking data");
}

$booking = new Booking($conn);
$bookingId = $booking->addBooking($userId, $eventId, $quantity, $totalPrice);

if ($bookingId) {
  header("Location: http://127.0.0.1:8081/event-system/confirmation.php?id=" . $bookingId);
exit();
}

die("Booking failed");
?>