<?php
header('Content-Type: application/json');
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

try {

    $stmt = $conn->prepare("
        UPDATE events 
        SET title=?, city=?, price=?, image=?, description=?, full_location=?, event_date=?, event_time=?
        WHERE id=?
    ");

    $result = $stmt->execute([
        $_POST['title'],
        $_POST['city'],
        $_POST['price'],
        $_POST['image'],
        $_POST['description'],
        $_POST['full_location'],
        $_POST['event_date'],
        $_POST['event_time'],
        $_POST['id']
    ]);

    echo json_encode([
        "success" => $result,
        "message" => $result ? "Updated successfully" : "Update failed (no rows affected)",
        "rows" => $stmt->rowCount()
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>