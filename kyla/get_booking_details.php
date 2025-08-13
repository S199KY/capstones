<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit('Access denied');
}

include 'db_connect.php';

$booking_id = intval($_GET['booking_id'] ?? 0);
if (!$booking_id) {
    exit('Invalid booking ID');
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE booking_id = ?");
$stmt->bind_param('i', $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    exit('Booking not found');
}

// Display booking info nicely formatted
?>

<table class="table table-bordered">
  <tbody>
    <tr><th>Event Name</th><td><?= htmlspecialchars($booking['event_name']) ?></td></tr>
    <tr><th>Category</th><td><?= htmlspecialchars($booking['event_category']) ?></td></tr>
    <tr><th>Date</th><td><?= htmlspecialchars($booking['event_date']) ?></td></tr>
    <tr><th>Start Time</th><td><?= htmlspecialchars($booking['start_time']) ?></td></tr>
    <tr><th>Duration (hours)</th><td><?= htmlspecialchars($booking['hours']) ?></td></tr>
    <tr><th>Guest Count</th><td><?= htmlspecialchars($booking['guest_count']) ?></td></tr>
    <tr><th>Total Price</th><td><?= number_format($booking['total_price'], 2) ?></td></tr>
    <tr><th>Status</th><td><?= htmlspecialchars($booking['status']) ?></td></tr>
    <tr><th>Reference No.</th><td><?= htmlspecialchars($booking['reference_no']) ?></td></tr>
    <tr><th>Created At</th><td><?= htmlspecialchars($booking['created_at']) ?></td></tr>
  </tbody>
</table>
