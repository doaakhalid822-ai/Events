<?php
header('Content-Type: application/json');
require_once 'db.php';

$db = new Database();
$conn = $db->connect();

try {

    $stmt = $conn->prepare("
        INSERT INTO events 
        (title, city, price, image, description, full_location, event_date, event_time)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['title'],
        $_POST['city'],
        $_POST['price'],
        $_POST['image'],
        $_POST['description'],
        $_POST['full_location'],
        $_POST['event_date'],
        $_POST['event_time']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Added successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>