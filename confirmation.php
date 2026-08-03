<?php
$bookingId = intval($_GET['id'] ?? $_GET['booking_id'] ?? 0);

if ($bookingId <= 0) {
    die("Invalid booking ID.");
}

$apiUrl = "http://172.20.10.2/event-system/get_booking.php?booking_id=" . $bookingId;

$json = @file_get_contents($apiUrl);

if ($json === false) {
    die("Cannot connect to get_booking.php");
}

$result = json_decode($json, true);

if (!is_array($result)) {
    die("Invalid JSON response: " . htmlspecialchars($json));
}

if (empty($result['success'])) {
    die("Booking not found. API message: " . htmlspecialchars($result['message'] ?? 'No message') . "<br>API URL: " . htmlspecialchars($apiUrl));
}

$booking = $result['booking'];
$qrText = "Booking ID: " . $booking['id'] .
          " | Name: " . $booking['user_name'] .
          " | Event: " . $booking['event_title'] .
          " | Tickets: " . $booking['quantity'] .
          " | Total: " . $booking['total_price'] . " SAR";

$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($qrText);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body { background:#faf7fd; }

        .confirmation-card {
            max-width: 650px;
            margin: 60px auto;
            background: white;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            text-align: center;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #4a148c;
            color: white;
            font-size: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .booking-info {
            background: #f3e5f5;
            border-radius: 16px;
            padding: 20px;
            text-align: left;
            margin-top: 25px;
        }

        .qr-box img {
            border: 8px solid #f3e5f5;
            border-radius: 15px;
            padding: 8px;
            background: white;
        }

        .btn-purple {
            background: #4a148c;
            color: white;
            border-radius: 12px;
            padding: 10px 22px;
            border: none;
        }

        .btn-purple:hover {
            background: #7b1fa2;
            color: white;
        }

        @media print {
            nav, .no-print { display:none !important; }
            body { background:white; }
            .confirmation-card { box-shadow:none; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <img src="assets/Logo.png" alt="Logo">
        </a>
    </div>
</nav>

<div class="container">
    <div class="confirmation-card">
        <div class="success-icon">✓</div>

        <h2 class="fw-bold mb-2" style="color:#4a148c;">Booking Confirmed</h2>
        <p class="text-muted">Your ticket has been booked successfully.</p>

        <div class="booking-info">
            <p><strong>Booking ID:</strong> <?= htmlspecialchars($booking['id']) ?></p>
            <p><strong>Customer Name:</strong> <?= htmlspecialchars($booking['user_name']) ?></p>
            <p><strong>Event:</strong> <?= htmlspecialchars($booking['event_title']) ?></p>
            <p><strong>Number of Tickets:</strong> <?= htmlspecialchars($booking['quantity']) ?></p>
            <p><strong>Total Price:</strong> <?= htmlspecialchars($booking['total_price']) ?> SAR</p>
            <p><strong>Booking Date:</strong> <?= htmlspecialchars($booking['booking_date']) ?></p>
        </div>

        <div class="qr-box mt-4">
            <h5 class="fw-bold" style="color:#4a148c;">Ticket QR Code</h5>
            <img src="<?= $qrUrl ?>" alt="Booking QR Code">
        </div>

        <div class="mt-4 no-print">
            <button onclick="window.print()" class="btn btn-purple me-2">Print QR / Ticket</button>
            <a href="Events.php" class="btn btn-outline-primary">Back to Events</a>
        </div>
    </div>
</div>

</body>
</html>