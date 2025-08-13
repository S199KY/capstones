<?php
// booking_success.php
require 'db_connect.php';
if (!isset($_GET['booking_id'])) die("Missing booking id.");
$booking_id = intval($_GET['booking_id']);

$stmt = $conn->prepare("SELECT b.*, u.full_name, v.venue_name FROM bookings b LEFT JOIN users u ON b.user_id=u.user_id LEFT JOIN venues v ON b.venue_id=v.venue_id WHERE b.booking_id = ?");
$stmt->bind_param("i",$booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$booking) die("Booking not found.");

$addons = $conn->query("SELECT ba.*, a.addon_name FROM booking_addons ba JOIN addons a ON ba.addon_id=a.addon_id WHERE ba.booking_id = $booking_id");
$payments = $conn->query("SELECT * FROM payments WHERE booking_id = $booking_id");
$payment = $payments->fetch_assoc();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Booking Success</title></head><body>
  <h1>Booking Submitted</h1>
  <p>Thank you, <?= htmlspecialchars($booking['full_name'] ?: 'Customer') ?>. Your booking has been created with status: <strong><?= htmlspecialchars($booking['status']) ?></strong></p>

  <h3>Booking details</h3>
  <p>Venue: <?= htmlspecialchars($booking['venue_name']) ?></p>
  <p>Event: <?= htmlspecialchars($booking['event_name']) ?> (<?= htmlspecialchars($booking['event_category']) ?>)</p>
  <p>Date/time: <?= htmlspecialchars($booking['event_date']) ?> <?= htmlspecialchars($booking['start_time']) ?></p>
  <p>Guests: <?= intval($booking['guest_count']) ?>, Hours: <?= intval($booking['hours']) ?></p>

  <h4>Add-ons</h4>
  <ul>
    <?php while($a = $addons->fetch_assoc()): ?>
      <li><?= htmlspecialchars($a['addon_name']) ?> — <?= intval($a['quantity']) ?> × = ₱<?= number_format($a['subtotal'],2) ?></li>
    <?php endwhile; ?>
  </ul>

  <p><strong>Total:</strong> ₱<?= number_format($booking['total_price'],2) ?></p>

  <h4>Payment proof</h4>
  <?php if ($payment): ?>
    <p>Uploaded: <?= htmlspecialchars($payment['filename']) ?> — status: <?= htmlspecialchars($payment['status']) ?></p>
  <?php else: ?>
    <p>No payment record found.</p>
  <?php endif; ?>

  <p>Admin will validate within 24 hours. After validation you'll receive a reference number you can use to check status.</p>

  <p><a href="check_status.php">Check booking status by reference</a></p>
</body></html>
