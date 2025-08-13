<?php
// payment_instructions.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['booking_data'])) {
    header("Location: book_now.php"); exit;
}
$bd = $_SESSION['booking_data'];

// fetch venue name and prices to calculate total for display
$stmt = $conn->prepare("SELECT * FROM venues WHERE venue_id = ?");
$stmt->bind_param("i", $bd['venue_id']);
$stmt->execute();
$venue = $stmt->get_result()->fetch_assoc();
$stmt->close();

// calc total
$total = 0;
$hours = max(1, intval($bd['hours']));
$venue_base = floatval($venue['base_price']);
$total += $venue_base * $hours;
$addons_list = [];
if (!empty($bd['addons'])) {
    foreach ($bd['addons'] as $aid => $qty) {
        $qty = intval($qty);
        if ($qty <=0) continue;
        $stmt = $conn->prepare("SELECT * FROM addons WHERE addon_id = ?");
        $stmt->bind_param("i",$aid);
        $stmt->execute();
        $a = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($a) {
            $subtotal = floatval($a['price_per_unit']) * $qty;
            $addons_list[] = ['name'=>$a['addon_name'],'qty'=>$qty,'unit_price'=>$a['price_per_unit'],'subtotal'=>$subtotal,'id'=>$aid];
            $total += $subtotal;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Payment Instructions</title></head>
<body>
  <h1>Step 3 — Payment Instructions</h1>

  <h3>Booking summary</h3>
  <p><strong>Event:</strong> <?= htmlspecialchars($bd['event_name']) ?> (<?= htmlspecialchars($bd['event_category']) ?>)</p>
  <p><strong>Venue:</strong> <?= htmlspecialchars($venue['venue_name']) ?></p>
  <p><strong>Date:</strong> <?= htmlspecialchars($bd['event_date']) ?> at <?= htmlspecialchars($bd['start_time']) ?></p>
  <p><strong>Hours:</strong> <?= intval($bd['hours']) ?></p>
  <p><strong>Guests:</strong> <?= intval($bd['guest_count']) ?></p>

  <?php if($addons_list): ?>
    <h4>Add-ons</h4>
    <ul>
      <?php foreach($addons_list as $a): ?>
        <li><?= htmlspecialchars($a['name']) ?> — <?= intval($a['qty']) ?> × ₱<?= number_format($a['unit_price'],2) ?> = ₱<?= number_format($a['subtotal'],2) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <h3>Total Due: ₱<?= number_format($total,2) ?></h3>

  <p>Make payment to this account: <strong>Account details here (e.g., bank, GCASH)</strong></p>
  <p>After payment, upload proof (screenshot/receipt) below. Admin will validate within 24 hours.</p>

  <form method="post" action="upload_payment.php" enctype="multipart/form-data">
    <input type="hidden" name="calc_total" value="<?= number_format($total,2,'.','') ?>">
    <label>Upload proof of payment (image/pdf):</label><br>
    <input type="file" name="proof" accept="image/*,application/pdf" required><br><br>
    <button type="submit">Upload Proof & Submit Booking</button>
  </form>
</body>
</html>
