<?php
require_once __DIR__ . '/bootstrap.php';
$user = require_user();
$eventId = positive_id($_GET['id'] ?? null);
$event = find_event($eventId);
$title = $event['title'] ?? '';
$city = $event['city'] ?? '';
$price = $event['price'] ?? 0;
$image = $event['image'] ?? 'assets/Logo.png';
$description = $event['description'] ?? '';
$fullLocation = $event['full_location'] ?? 'Location not available';
$eventDate = $event['event_date'] ?? 'Date not available';
$eventTime = $event['event_time'] ?? 'Time not available';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details - Saudi Event System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <img src="assets/Logo.png" alt="Logo">
        </a>

        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" id="navLinks"></ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-lg-7">
            <img src="<?= htmlspecialchars($image) ?>" class="event-header-img" alt="Event Banner">

            <h2 class="fw-bold mb-3" style="color: #4a148c;">
                <?= htmlspecialchars($title) ?>
            </h2>

            <div class="mb-4">
                <span class="badge bg-primary px-3 py-2 rounded-pill">
                    <?= htmlspecialchars($city) ?>
                </span>
                <span class="badge bg-secondary px-3 py-2 rounded-pill">Featured Event</span>
            </div>

            <h4 class="section-title">About this Event</h4>
            <p class="text-muted leading-relaxed">
                <?= htmlspecialchars($description) ?>
            </p>

            <h4 class="section-title mt-4">Location & Time</h4>
            <ul class="list-unstyled text-muted">
                <li>📍 <strong><?= htmlspecialchars($fullLocation) ?></strong></li>
                <li>📅 <strong><?= htmlspecialchars($eventDate) ?></strong></li>
                <li>⏰ <strong><?= htmlspecialchars($eventTime) ?></strong></li>
            </ul>
        </div>

        <div class="col-lg-5">
            <div class="booking-card">
                <h4 class="fw-bold mb-4 text-center">Complete Your Booking</h4>

                <div class="text-center mb-4">
                    <span class="text-muted d-block small">Price per person</span>
                    <div id="eventPrice" class="price-tag"><?= htmlspecialchars($price) ?> SAR</div>
                </div>

                <form id="bookingForm" method="POST" action="booking_process.php">
<?= csrf_field() ?>
<input type="hidden" name="event_id" value="<?= $eventId ?>">
<div class="mb-3">
                        <label class="form-label small fw-bold">Number of Tickets</label>
                        <select name="quantity" id="ticketQty" class="form-select" required>
                            <option value="1">1 Ticket</option>
                            <option value="2">2 Tickets</option>
                            <option value="3">3 Tickets</option>
                            <option value="4">4 Tickets</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" id="custName" class="form-control" value="<?= h($user['name']) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" id="custEmail" class="form-control" value="<?= h($user['email']) ?>" readonly>
                    </div>

                    <div class="total-price-box mb-4 d-flex justify-content-between align-items-center">
                        <span class="small fw-bold text-muted">Total Amount:</span>
                        <span id="totalPriceDisplay" class="h5 mb-0 fw-bold" style="color: #4a148c;">0 SAR</span>
                    </div>

                    <p class="text-muted">Demo booking only. No payment is collected.</p>
<button type="submit" class="btn-confirm mt-3 shadow">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/nav.js"></script>
<script>
const unitPrice = <?= (int) $price ?>;
const quantity = document.getElementById('ticketQty');
function updateTotal() { document.getElementById('totalPriceDisplay').textContent = unitPrice * Number(quantity.value) + ' SAR'; }
quantity.addEventListener('change', updateTotal);
updateTotal();
</script>
</body>
</html>
