<?php
$apiBase = "http://172.20.10.2/event-system"; // التعديل على الـ IP هنا

$json = @file_get_contents($apiBase . "/get_events.php"); // تغيير الرابط هنا
$events = json_decode($json, true);

if (!is_array($events)) {
    $events = [];
}

$events = array_reverse($events);
$totalEvents = count($events);

// مؤقتًا
$totalBookings = 0;
$totalRevenue = 0;
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Saudi Events</title>

    <script>
        const params = new URLSearchParams(window.location.search);

        if (params.get('auth') === '1' && params.get('role') === 'admin') {
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('isAdmin', 'true');
            localStorage.setItem('userId', params.get('id') || '');
            localStorage.setItem('userName', params.get('name') || '');
        }

        if (localStorage.getItem('isAdmin') !== 'true') {
            alert("Access Denied! Admins only.");
            window.location.href = "login-new.php";
        }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body { margin: 0; background: #faf7fd; }
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 240px;
            min-width: 240px;
            background: linear-gradient(180deg, #4a148c 0%, #6a1b9a 100%);
            color: white;
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h4 {
            color: white;
            font-size: 1.4rem;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: #f3e5f5;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 12px;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }
        .sidebar a.active {
            background: white;
            color: #4a148c;
            font-weight: 700;
        }
        .logout-admin {
            color: #ffccbc !important;
        }
        .main-content {
            margin-left: 240px;
            width: calc(100% - 240px);
            padding: 35px;
        }
        .card-stats {
            border: none;
            border-radius: 18px;
            background: white;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
            height: 100%;
        }
        .card-stats:hover {
            transform: translateY(-4px);
        }
        .card-stats h3 {
            color: #4a148c;
            margin: 0;
        }
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.06);
            overflow-x: auto;
        }
        .table thead th {
            background: #f3e5f5;
            color: #4a148c;
            font-weight: 700;
            border-bottom: none;
        }
        .table td,
        .table th {
            vertical-align: middle;
            white-space: nowrap;
        }
        .event-img-sm {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #f3e5f5;
        }
        .btn-add {
            background: #4a148c;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 600;
        }
        .btn-add:hover {
            background: #7b1fa2;
            color: white;
        }
        .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }
        .modal-header {
            border-bottom: none;
        }
        .modal-footer {
            border-top: none;
            padding: 15px 20px 20px;
        }
        .modal-body .form-control,
        .modal-body .form-select {
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid #d1c4e9;
        }
        .modal-body .form-control:focus,
        .modal-body .form-select:focus {
            border-color: #7b1fa2;
            box-shadow: 0 0 0 0.2rem rgba(123, 31, 162, 0.12);
        }
        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }
            .admin-layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <nav class="sidebar">
        <h4 class="fw-bold mb-4 text-center">Admin Panel</h4>
        <a href="#" class="active">Dashboard</a>
        <a href="index.html">View Website</a>
        <a href="Events.php">All Events</a>
        <a href="logout.php">Logout</a>
        <hr>
        <a href="javascript:void(0)" onclick="logoutAdmin()" class="logout-admin">Logout</a>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="fw-bold mb-0" style="color: #4a148c;">Events Management</h2>
            <button class="btn btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#addEventModal">
                + Add New Event
            </button>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card card-stats p-3 border-start border-primary border-4">
                    <h6 class="text-muted">Total Events</h6>
                    <h3 id="totalEvents" class="fw-bold"><?= $totalEvents ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stats p-3 border-start border-success border-4">
                    <h6 class="text-muted">Active Bookings</h6>
                    <h3 class="fw-bold"><?= $totalBookings ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-stats p-3 border-start border-warning border-4">
                    <h6 class="text-muted">Revenue</h6>
                    <h3 class="fw-bold text-success"><?= $totalRevenue ?> SAR</h3>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Event Name</th>
                        <th>City</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($events)): ?>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td>
                                    <img src="<?= htmlspecialchars($event['image']) ?>" class="event-img-sm" alt="Event">
                                </td>
                                <td><?= htmlspecialchars($event['title']) ?></td>
                                <td><?= htmlspecialchars($event['city']) ?></td>
                                <td><?= htmlspecialchars($event['price']) ?> SAR</td>
                                <td>
                                    <a href="http://172.20.10.2/event-system/edit_event.php?id=<?= urlencode($event['id']) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                       Update
                                    </a>

                                    <a href="http://172.20.10.2/event-system/delete_event.php?id=<?= urlencode($event['id']) ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this event?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No events found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background: #4a148c;">
                <h5 class="modal-title">New Event Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <form method="POST" action="http://172.20.10.2/event-system/add_event.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Event Name</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Price (SAR)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Image Path</label>
                        <input type="text" name="image" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Location</label>
                        <input type="text" name="full_location" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Event Date</label>
                        <input type="text" name="event_date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Event Time</label>
                        <input type="text" name="event_time" class="form-control" required>
                    </div>

                    <div class="modal-footer px-0 pb-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-add px-4">Save Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function logoutAdmin() {
    localStorage.removeItem('isAdmin');
    localStorage.removeItem('isLoggedIn');
    localStorage.removeItem('userId');
    localStorage.removeItem('userName');
    window.location.href = "login-new.php";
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