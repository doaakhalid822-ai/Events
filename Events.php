<?php
require_once __DIR__ . '/bootstrap.php';
$events = event_service()->getEvents();
$cities = [];
foreach ($events as $event) {
    if (isset($event['city']) && !in_array($event['city'], $cities)) {
        $cities[] = $event['city'];
    }
}
sort($cities);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Events - Saudi Event Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
</head>

<body>
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <img src="assets/Logo.png" alt="System Logo">
        </a>
        <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" id="navLinks">
                <li class="nav-item">
                    <a class="nav-link" href="index.html">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="Events.php">Events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login-new.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Admin.php">Admin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="page-header">
    <div class="container">
        <h1 class="display-5 fw-bold">Explore All Events</h1>
        <p class="lead">The best entertainment and cultural experiences in Saudi Arabia</p>
    </div>
</header>

<main class="container my-5">
    <div class="row mb-5 justify-content-center">
        <div class="col-md-10 text-center">
            <button class="btn btn-primary filter-btn mb-2" data-filter="all">All</button>

            <?php foreach ($cities as $city): ?>
                <button class="btn btn-outline-primary filter-btn mb-2" data-filter="<?php echo htmlspecialchars($city); ?>">
                    <?php echo htmlspecialchars($city); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($events)): ?>
            <?php foreach ($events as $event): ?>
                <div class="col-md-4 mb-4 event-item" data-category="<?php echo htmlspecialchars($event['city']); ?>">
                    <div class="card event-card position-relative">
                        <span class="badge-location"><?php echo htmlspecialchars($event['city']); ?></span>

                        <img src="<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>">

                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p class="card-text text-muted small">
                                <?php echo htmlspecialchars($event['description']); ?>
                            </p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-primary fw-bold"><?php echo htmlspecialchars($event['price']); ?> SAR</span>
                                <a href="details.php?id=<?php echo $event['id']; ?>" class="btn btn-details">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No events available.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">© 2026 Saudi Event Booking System - All Rights Reserved</p>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/nav.js"></script>
<script src="assets/events.js"></script>
</body>
</html>
