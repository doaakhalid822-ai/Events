<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/User.php';
require_post();
$data = is_api() ? json_decode(file_get_contents('php://input'), true) : $_POST;
if (!is_array($data)) fail(422, 'Invalid login data.');
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
if (!is_string($email) || !is_string($password) || !filter_var(trim($email), FILTER_VALIDATE_EMAIL) || strlen($password) > 4096) fail(422, 'Enter a valid email and password.');
$user = (new User(db()))->login(trim($email), $password);
if (!$user) {
    if (is_api()) fail(401, 'Invalid email or password.');
    $_SESSION['login_error'] = 'Invalid email or password.';
    header('Location: login-new.php?return=' . rawurlencode(safe_return($data['return_url'] ?? '')));
    exit;
}
session_regenerate_id(true);
$_SESSION = ['user_id' => (int) $user['id'], 'csrf' => bin2hex(random_bytes(32))];
$redirect = safe_return($data['return_url'] ?? '', $user['role'] === 'admin' ? 'Admin.php' : 'Events.php');
if (is_api()) json_response(['success' => true, 'user' => $user, 'csrf_token' => csrf_token(), 'redirect' => $redirect]);
header('Location: ' . $redirect, true, 303);
exit;
