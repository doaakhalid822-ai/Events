<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;

$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event not found");
}
?>

<form method="POST" action="update_event.php">
    <input type="hidden" name="id" value="<?= $event['id'] ?>">

    <input type="text" name="title" value="<?= $event['title'] ?>" placeholder="Title">
    <input type="text" name="city" value="<?= $event['city'] ?>" placeholder="City">
    <input type="text" name="price" value="<?= $event['price'] ?>" placeholder="Price">
    <input type="text" name="image" value="<?= $event['image'] ?>" placeholder="Image">
    <textarea name="description"><?= $event['description'] ?></textarea>
    <input type="text" name="full_location" value="<?= $event['full_location'] ?>">
    <input type="date" name="event_date" value="<?= $event['event_date'] ?>">
    <input type="time" name="event_time" value="<?= $event['event_time'] ?>">

    <button type="submit">Update Event</button>
</form>
?>