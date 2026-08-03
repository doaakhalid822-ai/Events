<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.html">
            <img src="assets/Logo.png" alt="Event Booking Logo">
        </a>

        <div class="ms-auto">
            <a href="index.html" class="nav-link d-inline">Home</a>
            <a href="Events.php" class="nav-link d-inline">Events</a>
        </div>
    </div>
</nav>

<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">Logout Confirmation</h1>
        <p class="lead">Are you sure you want to log out?</p>
    </div>
</section>

<div class="container my-5">
    <div class="card shadow border-0 rounded-4 mx-auto text-center p-4" style="max-width: 520px;">
        <h3 class="fw-bold mb-3" style="color:#4a148c;">Account Information</h3>

        <p class="mb-2"><strong>Name:</strong> <span id="userName">Guest</span></p>
        <p class="mb-4"><strong>Email:</strong> <span id="userEmail">Not available</span></p>

        <button class="btn btn-danger w-100 mb-3" onclick="confirmLogout()">Confirm Logout</button>
        <a href="index.html" class="btn btn-outline-primary w-100">Cancel</a>
    </div>
</div>

<footer class="footer text-center">
    <div class="container">
        <p class="mb-0">© 2026 Saudi Event Booking System - All Rights Reserved</p>
    </div>
</footer>

<script>
const name = localStorage.getItem("userName") || "Guest";
const email = localStorage.getItem("userEmail") || "Not available";

document.getElementById("userName").innerText = name;
document.getElementById("userEmail").innerText = email;

function confirmLogout() {
    localStorage.removeItem("auth_token");
    localStorage.removeItem("isLoggedIn");
    localStorage.removeItem("isAdmin");
    localStorage.removeItem("userId");
    localStorage.removeItem("userName");
    localStorage.removeItem("userEmail");

    alert("You have been logged out successfully.");
    window.location.href = "index.html";
    
}
</script>

</body>
</html>