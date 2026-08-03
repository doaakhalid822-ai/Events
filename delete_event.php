<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: Admin.php");
    exit();
}

$id = urlencode($_GET['id']);

// 🔥 مهم: يشير لملف API مو نفسه
$apiUrl = "http://localhost/event-system/delete_event_api.php?id=" . $id;

$response = file_get_contents($apiUrl);

if ($response === false) {
    die("Failed to connect to API");
}

$result = json_decode($response, true);

if (!is_array($result)) {
    die("Invalid JSON: " . htmlspecialchars($response));
}

if (!empty($result['success'])) {
    header("Location: Admin.php");
    exit();
} else {
    $msg = $result['message'] ?? 'Unknown error';
    die("DELETE ERROR: " . htmlspecialchars($msg));
}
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