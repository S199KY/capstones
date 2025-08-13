<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Access denied']);
    exit();
}

include 'db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$booking_id = $data['booking_id'] ?? null;
$event_date = $data['event_date'] ?? null;
$start_time = $data['start_time'] ?? null;

if (!$booking_id || !$event_date || !$start_time) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit();
}

$stmt = $conn->prepare("UPDATE bookings SET event_date = ?, start_time = ? WHERE booking_id = ?");
$stmt->bind_param('ssi', $event_date, $start_time, $booking_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
