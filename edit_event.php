<?php
require_once __DIR__ . '/bootstrap.php';
require_user(true);
$event = find_event(positive_id($_GET['id'] ?? null));
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event - Saudi Events</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="style.css"></head>
<body><main class="container my-5" style="max-width:760px"><h1>Edit Event</h1>
<form method="post" action="update_event.php">
<?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
<?php foreach (['title' => 'Event Name', 'city' => 'City', 'price' => 'Price (whole SAR)', 'image' => 'Image Path', 'description' => 'Description', 'full_location' => 'Location', 'event_date' => 'Date / Date Range', 'event_time' => 'Time / Time Range'] as $field => $label): ?>
<div class="mb-3"><label class="form-label" for="<?= h($field) ?>"><?= h($label) ?></label>
<?php if ($field === 'description'): ?><textarea class="form-control" id="description" name="description" required><?= h($event[$field]) ?></textarea>
<?php else: ?><input class="form-control" id="<?= h($field) ?>" name="<?= h($field) ?>" value="<?= h($event[$field]) ?>" required <?= $field === 'price' ? 'type="number" min="0" max="1000000" step="1"' : 'type="text"' ?>><?php endif; ?></div>
<?php endforeach; ?>
<button class="btn btn-primary" type="submit">Save Changes</button> <a href="Admin.php" class="btn btn-outline-secondary">Cancel</a>
</form></main></body></html>
