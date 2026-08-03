<?php
$bookingId = $_GET['booking_id'] ?? null;

if (!$bookingId) {
    die("Invalid booking");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تذكرة الحجز</title>
</head>
<body onload="window.print()">

<h1>🎟 تذكرة الحجز</h1>
<p>رقم الحجز:</p>
<h2>#<?= htmlspecialchars($bookingId) ?></h2>

</body>
</html>
