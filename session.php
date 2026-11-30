<?php
define('JSON_RESPONSE', true);
require_once __DIR__ . '/bootstrap.php';
json_response(['user' => current_user(), 'csrf_token' => csrf_token()]);
