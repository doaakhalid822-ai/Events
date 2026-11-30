<?php
class User
{
    public function __construct(private PDO $conn) {}
    public function login(string $email, string $password): ?array {
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, $user['password'])) return null;
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $update = $this->conn->prepare('UPDATE users SET password = ? WHERE id = ?');
            $update->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        unset($user['password']);
        return $user;
    }
}
