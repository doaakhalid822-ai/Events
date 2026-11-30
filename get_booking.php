<?php
define('JSON_RESPONSE', true);
require_once __DIR__ . '/bootstrap.php';
require_user();
json_response(['success' => true, 'booking' => owned_booking(positive_id($_GET['booking_id'] ?? null))]);
