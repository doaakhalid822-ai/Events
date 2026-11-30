<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../db.php';
$db = (new Database())->connect();
$db->exec('ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL');
$users = $db->query('SELECT id, password FROM users')->fetchAll();
$update = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
$count = 0;
$db->beginTransaction();
try {
    foreach ($users as $user) {
        if (password_get_info($user['password'])['algo'] === null) {
            $update->execute([password_hash($user['password'], PASSWORD_DEFAULT), $user['id']]);
            $count++;
        }
    }
    $db->commit();
} catch (Throwable $e) { $db->rollBack(); throw $e; }
echo "Migrated $count password(s). Run again safely; existing hashes are preserved.\n";
