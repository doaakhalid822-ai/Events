<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: Admin.php");
    exit();
}

$apiUrl = "http://172.20.10.2/event-system/add_event.php";

$data = [
    'title' => trim($_POST['title'] ?? ''),
    'city' => trim($_POST['city'] ?? ''),
    'price' => trim($_POST['price'] ?? ''),
    'image' => trim($_POST['image'] ?? ''),
    'description' => trim($_POST['description'] ?? ''),
    'full_location' => trim($_POST['full_location'] ?? ''),
    'event_date' => trim($_POST['event_date'] ?? ''),
    'event_time' => trim($_POST['event_time'] ?? '')
];

$options = [
    'http' => [
        'method'  => 'POST',
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($data),
        'timeout' => 15
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($apiUrl, false, $context);

$result = json_decode($response, true);

if (!empty($result['success'])) {
    echo "<script>
        alert('Event added successfully!');
        window.location.href = 'Admin.php';
    </script>";
} else {
    $msg = $result['message'] ?? 'Add failed';
    echo "<script>
        alert('Error: $msg');
        window.location.href = 'Admin.php';
    </script>";
}
?>