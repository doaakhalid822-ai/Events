<?php
require_once __DIR__ . '/bootstrap.php';
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
$return = isset($_GET['return']) ? safe_return($_GET['return']) : '';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Saudi Event Booking System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

    <div class="login-card">
        <a href="index.html">
            <img src="assets/Logo.png" alt="Logo">
        </a>

        <h3 class="fw-bold mb-4" style="color: #4a148c;">Welcome Back</h3>
<p role="alert"><?= h($error) ?></p>
<form id="loginForm" action="login_process.php" method="POST">
<?= csrf_field() ?>
<input type="hidden" name="return_url" value="<?= h($return) ?>">


            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" autocomplete="username" placeholder="name@example.com" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn-login shadow">Login</button>
        </form>

        <a href="index.html" class="back-home">← Back to Home</a>
    </div>

</body>
</html>
