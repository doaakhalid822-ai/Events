<?php
require_once 'db.php';
require_once 'Booking.php';

header('Content-Type: application/json');

$bookingId = intval($_GET['booking_id'] ?? 0);

if ($bookingId <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid booking ID"
    ]);
    exit();
}

$database = new Database();
$conn = $database->connect();

$booking = new Booking($conn);
$data = $booking->getBookingById($bookingId);

if ($data) {
    echo json_encode([
        "success" => true,
        "booking" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Booking not found"
    ]);
}
?>