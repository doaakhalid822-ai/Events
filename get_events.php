<?php
require_once '../db.php';
require_once '../event_bl.php';

header('Content-Type: application/json');

$eventBL = new EventBL($conn);
echo json_encode($eventBL->getEvents());
?>