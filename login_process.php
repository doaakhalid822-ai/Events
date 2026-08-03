<?php
require_once 'db.php';

$presentationBase = "http://127.0.0.1:8081/event-system";

$database = new Database();
$conn = $database->connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $presentationBase/http://127.0.0.1:8081/event-system/login-new.php");
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$returnUrl = trim($_POST['return_url'] ?? '');

if ($email === '' || $password === '') {
    echo "<script>
        alert('Please enter email and password');
        window.location.href = '$presentationBase/http://127.0.0.1:8081/event-system/login-new.php';
    </script>";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['password'] !== $password) {
    echo "<script>
        alert('Invalid email or password');
        window.location.href = '$presentationBase/login-new.php';
    </script>";
    exit();
}

$role = ($user['role'] === 'admin') ? 'admin' : 'user';

if (!empty($returnUrl)) {
    $redirect = $returnUrl;
} else {
    $redirect = ($role === 'admin')
        ? "$presentationBase/Admin.php"
        : "$presentationBase/index.html";
}

$separator = (strpos($redirect, '?') !== false) ? '&' : '?';

header("Location: " . $redirect . $separator .
    "auth=1&role=" . $role .
    "&id=" . urlencode($user['id']) .
    "&name=" . urlencode($user['name'])
);
exit();
?>