<?php
declare(strict_types=1);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('saudi_events');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
if (!session_start()) {
    http_response_code(500);
    exit('Session storage is unavailable. Check the server configuration.');
}
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    fail(500, 'The request could not be completed. Check the server log and database setup.');
});
function is_api(): bool { return defined('JSON_RESPONSE') && JSON_RESPONSE; }
function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}
function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function fail(int $status, string $message): never {
    if (is_api()) json_response(['success' => false, 'message' => $message], $status);
    http_response_code($status);
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><title>Saudi Events</title><h1>' . h($message) . '</h1><p><a href="Events.php">Back to events</a></p></html>';
    exit;
}
function db(): PDO {
    static $connection;
    if (!$connection) {
        require_once __DIR__ . '/db.php';
        $connection = (new Database())->connect();
    }
    return $connection;
}
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    // Read the current role from the server, including account/role changes.
    $stmt = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
function require_user(bool $admin = false): array {
    $user = current_user();
    if (!$user) {
        if (is_api()) fail(401, 'Please log in.');
        $return = basename($_SERVER['SCRIPT_NAME']);
        if ($return === 'details.php') $return .= '?id=' . (int) ($_GET['id'] ?? 0);
        header('Location: login-new.php?return=' . rawurlencode($return));
        exit;
    }
    if ($admin && $user['role'] !== 'admin') fail(403, 'Administrator access required.');
    return $user;
}
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">'; }
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        fail(405, 'Use POST for this action.');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) fail(403, 'Invalid request token. Reload the form and try again.');
}
function positive_id($value): int {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) fail(422, 'Invalid ID.');
    return $id;
}
function safe_return($value, string $fallback = 'Events.php'): string {
    if (!is_string($value)) return $fallback;
    return preg_match('/\A(?:index\.html|Events\.php|Admin\.php|details\.php\?id=[1-9][0-9]*)\z/', $value) ? $value : $fallback;
}
function event_service(): EventBL {
    require_once __DIR__ . '/event_bl.php';
    return new EventBL(db());
}
function find_event(int $id): array {
    $stmt = db()->prepare('SELECT * FROM events WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: fail(404, 'Event not found.');
}
function owned_booking(int $id): array {
    $user = require_user();
    require_once __DIR__ . '/Booking.php';
    $booking = (new Booking(db()))->getBookingById($id);
    if (!$booking || ((int) $booking['user_id'] !== (int) $user['id'] && $user['role'] !== 'admin')) fail(404, 'Booking not found.');
    return $booking;
}
