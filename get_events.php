<?php
define('JSON_RESPONSE', true);
require_once __DIR__ . '/bootstrap.php';
json_response(event_service()->getEvents());
