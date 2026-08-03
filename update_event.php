<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: Admin.php");
    exit();
}

$apiUrl = "http://172.20.10.2/event-system/update_event_api.php";

$data = [
    'id' => $_POST['id'],
    'title' => $_POST['title'],
    'city' => $_POST['city'],
    'price' => $_POST['price'],
    'image' => $_POST['image'],
    'description' => $_POST['description'],
    'full_location' => $_POST['full_location'],
    'event_date' => $_POST['event_date'],
    'event_time' => $_POST['event_time']
];

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($data),
        'timeout' => 15
    ]
];

$response = file_get_contents($apiUrl, false, stream_context_create($options));
$result = json_decode($response, true);

if (!empty($result['success'])) {
    echo "<script>
        alert('Event updated successfully!');
        window.location.href = 'Admin.php';
    </script>";
} else {
    $msg = $result['message'] ?? 'Update failed';
    echo "<script>
        alert('$msg');
        window.location.href = 'Admin.php';
    </script>";
}
?>