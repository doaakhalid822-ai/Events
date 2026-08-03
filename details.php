<?php
$dataBase = "http://172.20.10.2/event-system";
$presentationBase = "http://127.0.0.1:8081/event-system";

$eventId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($eventId <= 0) {
    die("Invalid event ID.");
}

$json = @file_get_contents($dataBase . "/get_events.php");

if ($json === false) {
    die("Cannot connect to data device.");
}

$events = json_decode($json, true);

if (!is_array($events)) {
    die("Invalid data response.");
}

$event = null;

foreach ($events as $e) {
    if ((int)$e['id'] === $eventId) {
        $event = $e;
        break;
    }
}

if (!$event) {
    die("Event not found.");
}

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

                <form id="bookingForm" method="POST" action="http://172.20.10.2/event-system/booking_process.php">
                    <input type="hidden" name="event_id" value="<?= $eventId ?>">
                    <input type="hidden" name="user_id" id="userIdInput">
                    <input type="hidden" name="quantity" id="quantityInput">
                    <input type="hidden" name="total_price" id="totalPriceInput">
                    <input type="hidden" name="return_url" value="<?= $presentationBase ?>/confirmation.php">
                    <input type="hidden" name="return_url" id="returnUrl">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Number of Tickets</label>
                        <select id="ticketQty" class="form-select" required>
                            <option value="1">1 Ticket</option>
                            <option value="2">2 Tickets</option>
                            <option value="3">3 Tickets</option>
                            <option value="4">4 Tickets</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" id="custName" class="form-control" placeholder="Enter your name" required minlength="3">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" id="custEmail" class="form-control" placeholder="name@example.com" required>
                    </div>

                    <div class="total-price-box mb-4 d-flex justify-content-between align-items-center">
                        <span class="small fw-bold text-muted">Total Amount:</span>
                        <span id="totalPriceDisplay" class="h5 mb-0 fw-bold" style="color: #4a148c;">0 SAR</span>
                    </div>

                    <h5 class="fw-bold mt-4 mb-3 small" style="color: #4a148c;">Payment Information</h5>
                    <input type="text" class="form-control mb-3" placeholder="Card Number" required minlength="12" maxlength="16">

                    <div class="row">
                        <div class="col-6 mb-3">
                            <input type="text" class="form-control" placeholder="MM/YY" required pattern="^(0[1-9]|1[0-2])\/([0-9]{2})$">
                        </div>
                        <div class="col-6 mb-3">
                            <input type="text" class="form-control" placeholder="CVV" required pattern="^[0-9]{3,4}$">
                        </div>
                    </div>

                    <button type="submit" class="btn-confirm mt-3 shadow">Confirm & Pay Now</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function login() {
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    fetch("http://172.20.10.2/event-system/login-api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert("Login failed");
            return;
        }

        // 🔥 حفظ التوكن في LocalStorage
        localStorage.setItem("auth_token", data.token);

        // تحويل المستخدم
        window.location.href = "home.html";
    });
}
</script>
<script>
const params = new URLSearchParams(window.location.search);

if (params.get('auth') === '1') {
    localStorage.setItem('isLoggedIn', 'true');
    localStorage.setItem('isAdmin', params.get('role') === 'admin' ? 'true' : 'false');
    localStorage.setItem('userId', params.get('id') || '');
    localStorage.setItem('userName', params.get('name') || '');

    window.history.replaceState({}, document.title, window.location.pathname + window.location.search.replace(/([?&])auth=1[^#]*/, ''));
}
</script>
<script>
const unitPrice = <?= (int)$price ?>;
const ticketQty = document.getElementById('ticketQty');
const totalPriceDisplay = document.getElementById('totalPriceDisplay');

function calculateTotal() {
    const quantity = parseInt(ticketQty.value);
    const total = unitPrice * quantity;
    totalPriceDisplay.innerText = total + " SAR";
}

ticketQty.addEventListener('change', calculateTotal);
calculateTotal();

function updateNavbar() {
    const navLinks = document.getElementById('navLinks');
    const isLoggedIn = localStorage.getItem('isLoggedIn');
    const isAdmin = localStorage.getItem('isAdmin');

    navLinks.innerHTML = `
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="Events.php">Events</a></li>
    `;

    if (isLoggedIn === 'true') {
        navLinks.innerHTML += `<li class="nav-item"><a class="nav-link logout-link" href="#" onclick="handleLogout()">Logout</a></li>`;

        if (isAdmin === 'true') {
            navLinks.innerHTML += `<li class="nav-item"><a class="nav-link" href="Admin.php">Admin</a></li>`;
        }
    } else {
        navLinks.innerHTML += `<li class="nav-item"><a class="nav-link" href="login-new.php">Login</a></li>`;
    }
}

function handleLogout() {
    localStorage.removeItem('isLoggedIn');
    localStorage.removeItem('isAdmin');
    localStorage.removeItem('userId');
    alert("Logged out successfully!");
    window.location.href = "login-new.php";
}

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    const isLoggedIn = localStorage.getItem('isLoggedIn');
    const userId = localStorage.getItem('userId');

    if (isLoggedIn !== "true" || !userId) {
        e.preventDefault();
        alert("Please log in to your account first to complete the payment!");
        window.location.href = "login-new.php";
        return;
    }

    const quantity = parseInt(ticketQty.value);
    const total = unitPrice * quantity;

    document.getElementById('userIdInput').value = userId;
    document.getElementById('quantityInput').value = quantity;
    document.getElementById('totalPriceInput').value = total;
});

updateNavbar();
</script>
<script>
const authParams = new URLSearchParams(window.location.search);

if (authParams.get('auth') === '1') {
    localStorage.setItem('isLoggedIn', 'true');
    localStorage.setItem('isAdmin', authParams.get('role') === 'admin' ? 'true' : 'false');
    localStorage.setItem('userId', authParams.get('id') || '');
    localStorage.setItem('userName', authParams.get('name') || '');

    const cleanUrl = window.location.origin + window.location.pathname + '?id=' + authParams.get('id_event');
    window.history.replaceState({}, document.title, cleanUrl);
}
</script>
<script>
const params = new URLSearchParams(window.location.search);
const returnUrl = params.get('return');

if (returnUrl) {
    document.getElementById('returnUrl').value = returnUrl;
}
</script>
<script>

const params = new URLSearchParams(window.location.search);

if (params.get('auth') === '1') {
    localStorage.setItem('isLoggedIn', 'true');
    localStorage.setItem('isAdmin', params.get('role') === 'admin' ? 'true' : 'false');
    localStorage.setItem('userId', params.get('id') || '');
    localStorage.setItem('userName', params.get('name') || '');

    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>