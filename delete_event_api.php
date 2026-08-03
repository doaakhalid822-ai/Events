<?php
header('Content-Type: application/json');

require_once 'db.php';

// 🔥 لازم تسوين الاتصال بالطريقة الصحيحة
$db = new Database();
$conn = $db->connect();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        "success" => false,
        "message" => "Missing ID"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);

    $affected = $stmt->rowCount();

    if ($affected > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Deleted successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "No event found with this ID"
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>