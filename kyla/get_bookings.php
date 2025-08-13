<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Access denied');
}

include 'db_connect.php';

header('Content-Type: application/json');

$sql = "SELECT booking_id, event_name, event_date, start_time, hours FROM bookings WHERE status = 'confirmed'";
$result = $conn->query($sql);

$events = [];

while ($row = $result->fetch_assoc()) {
    $start = $row['event_date'] . 'T' . $row['start_time'];
    $endDateTime = new DateTime($start);
    $endDateTime->modify('+' . $row['hours'] . ' hours');
    $end = $endDateTime->format('Y-m-d\TH:i:s');

    $events[] = [
        'id' => $row['booking_id'],
        'title' => $row['event_name'],
        'start' => $start,
        'end' => $end,
        'allDay' => false,
    ];
}

echo json_encode($events);
