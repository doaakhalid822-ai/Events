<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/Booking.php';
$user = require_user();
require_post();
$event = find_event(positive_id($_POST['event_id'] ?? null));
$quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4]]);
if ($quantity === false) fail(422, 'Choose between 1 and 4 tickets.');
$total = (int) $event['price'] * $quantity;
$bookingId = (new Booking(db()))->addBooking((int) $user['id'], (int) $event['id'], $quantity, $total);
header('Location: confirmation.php?id=' . $bookingId, true, 303);
exit;
