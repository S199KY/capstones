<?php
// check_status.php
require 'db_connect.php';
$booking = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ref'])) {
    $ref = trim($_POST['ref']);
    $stmt = $conn->prepare("SELECT b.*, u.full_name, v.venue_name FROM bookings b LEFT JOIN users u ON b.user_id=u.user_id LEFT JOIN venues v ON b.venue_id=v.venue_id WHERE b.reference_no = ?");
    $stmt->bind_param("s",$ref);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($booking) {
        $addons = $conn->query("SELECT ba.*, a.addon_name FROM booking_addons ba JOIN addons a ON ba.addon_id=a.addon_id WHERE ba.booking_id = " . intval($booking['booking_id']));
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Check Booking Status</title></head><body>
  <h1>Check Booking Status</h1>
  <form method="post">
    Reference number: <input name="ref" required>
    <button type="submit">Check</button>
  </form>

  <?php if($booking): ?>
    <h2>Booking <?= htmlspecialchars($booking['reference_no']) ?> — <?= htmlspecialchars($booking['status']) ?></h2>
    <p>Customer: <?= htmlspecialchars($booking['full_name']) ?></p>
    <p>Venue: <?= htmlspecialchars($booking['venue_name']) ?></p>
    <p>Event: <?= htmlspecialchars($booking['event_name']) ?> on <?= htmlspecialchars($booking['event_date']) ?></p>
    <p>Total: ₱<?= number_format($booking['total_price'],2) ?></p>
    <h4>Add-ons</h4>
    <ul><?php while($a = $addons->fetch_assoc()): ?>
      <li><?= htmlspecialchars($a['addon_name']) ?> — <?= intval($a['quantity']) ?> — ₱<?= number_format($a['subtotal'],2) ?></li>
    <?php endwhile; ?></ul>
  <?php elseif($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <p>No booking found for that reference.</p>
  <?php endif; ?>
</body></html>
