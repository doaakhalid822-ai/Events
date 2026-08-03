<?php
require_once '../db.php';
header("Content-Type: application/json");

$database = new Database();
$conn = $database->connect();

$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['password'] !== $password) {
    echo json_encode(["success" => false, "message" => "Invalid login"]);
    exit();
}

// 🔥 إنشاء Token بسيط (تقدر تطوره لاحقاً)
$token = base64_encode(json_encode([
    "id" => $user['id'],
    "name" => $user['name'],
    "role" => $user['role'],
    "time" => time()
]));

echo json_encode([
    "success" => true,
    "token" => $token
]);
exit();
?>