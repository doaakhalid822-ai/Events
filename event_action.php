<?php
require_once __DIR__ . '/bootstrap.php';
require_user(true);
require_post();
if (!isset($action) || !in_array($action, ['add', 'update', 'delete'], true)) fail(404, 'Action not found.');
try {
    $service = event_service();
    if ($action === 'add') {
        $service->addEvent($_POST);
    } else {
        $id = positive_id($_POST['id'] ?? null);
        find_event($id);
        if ($action === 'update') $service->updateEvent($id, $_POST);
        else $service->deleteEvent($id);
    }
} catch (InvalidArgumentException $e) {
    fail(422, $e->getMessage());
} catch (PDOException $e) {
    if ($e->getCode() === '23000') fail(409, 'This event has bookings and cannot be deleted.');
    throw $e;
}
if (is_api()) json_response(['success' => true]);
header('Location: Admin.php', true, 303);
exit;
