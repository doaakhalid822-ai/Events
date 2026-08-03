<?php
$apiBase = "http://172.20.10.2/event-system";  // عنوان جهاز الـ Data (الجهاز الثاني)

$json = file_get_contents($apiBase . "/get_events.php");  // جلب بيانات الفعاليات
$events = json_decode($json, true);  // تحويل البيانات إلى مصفوفة

if (!is_array($events)) {
    $events = [];
}

$cities = [];
foreach ($events as $event) {
    if (isset($event['city']) && !in_array($event['city'], $cities)) {
        $cities[] = $event['city'];
    }
}
sort($cities);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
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

<script>
    const buttons = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.event-item');

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => {
                b.classList.remove('btn-primary');
                b.classList.add('btn-outline-primary');
            });

            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');

            const filter = btn.getAttribute('data-filter');

            items.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            });
        });
    });

    function updateNavbar() {
        const navLinks = document.getElementById('navLinks');
        const isLoggedIn = localStorage.getItem('isLoggedIn');
        const isAdmin = localStorage.getItem('isAdmin');

        navLinks.innerHTML = `
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="Events.php">Events</a></li>
        `;

        if (isLoggedIn === 'true') {
            navLinks.innerHTML += `
                <li class="nav-item"><a class="nav-link logout-link" onclick="handleLogout()">Logout</a></li>
            `;

            if (isAdmin === 'true') {
                navLinks.innerHTML += `
                    <li class="nav-item"><a class="nav-link" href="Admin.php">Admin</a></li>
                `;
            }
        } else {
            navLinks.innerHTML += `
                <li class="nav-item"><a class="nav-link" href="login-new.php">Login</a></li>
            `;
        }
    }

    function handleLogout() {
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('isAdmin');
        alert("You have been logged out.");
        window.location.reload();
    }

    window.onload = updateNavbar;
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