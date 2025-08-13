<?php
// admin_validate.php
session_start();
require 'db_connect.php';
// NOTE: you must protect this page so only admins can access. For demo, we skip auth check.

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['booking_id'])) {
    $bid = intval($_POST['booking_id']);
    if ($_POST['action'] === 'approve') {
        // generate unique reference
        do {
            $ref = strtoupper(substr(sha1(uniqid('', true)),0,10));
            $chk = $conn->prepare("SELECT booking_id FROM bookings WHERE reference_no = ?");
            $chk->bind_param("s",$ref);
            $chk->execute();
            $exists = $chk->get_result()->num_rows > 0;
            $chk->close();
        } while($exists);
        $upd = $conn->prepare("UPDATE bookings SET status='confirmed', reference_no=? WHERE booking_id=?");
        $upd->bind_param("si",$ref,$bid);
        $upd->execute();
        $upd->close();
        // update payments table validated_at and status
        $upd2 = $conn->prepare("UPDATE payments SET status='approved', validated_at=NOW() WHERE booking_id=?");
        $upd2->bind_param("i",$bid);
        $upd2->execute();
        $upd2->close();
    } elseif ($_POST['action'] === 'reject') {
        $upd = $conn->prepare("UPDATE bookings SET status='rejected' WHERE booking_id=?");
        $upd->bind_param("i",$bid);
        $upd->execute();
        $upd->close();
        $upd2 = $conn->prepare("UPDATE payments SET status='rejected', validated_at=NOW() WHERE booking_id=?");
        $upd2->bind_param("i",$bid);
        $upd2->execute();
        $upd2->close();
    }
    header("Location: admin_validate.php");
    exit;
}

// list pending_validation bookings
$res = $conn->query("SELECT b.*, u.full_name, v.venue_name, p.filename, p.status as p_status FROM bookings b LEFT JOIN users u ON b.user_id=u.user_id LEFT JOIN venues v ON b.venue_id=v.venue_id LEFT JOIN payments p ON p.booking_id=b.booking_id WHERE b.status='pending_validation'");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Validate</title></head><body>
<h1>Admin — Validate Payments</h1>
<?php while($r = $res->fetch_assoc()): ?>
  <div style="border:1px solid #ccc;padding:10px;margin:10px 0">
    <p><strong>Booking #<?= $r['booking_id'] ?></strong> — <?= htmlspecialchars($r['full_name']) ?> — <?= htmlspecialchars($r['venue_name']) ?></p>
    <p>Amount: ₱<?= number_format($r['total_price'],2) ?></p>
    <p>Proof file: <?php if($r['filename']) echo "<a href='uploads/".htmlspecialchars($r['filename'])."' target='_blank'>".$r['filename']."</a>"; else echo "No file"; ?></p>
    <form method="post" style="display:inline-block">
      <input type="hidden" name="booking_id" value="<?= $r['booking_id'] ?>">
      <button name="action" value="approve" onclick="return confirm('Approve?')">Approve</button>
    </form>
    <form method="post" style="display:inline-block;margin-left:10px">
      <input type="hidden" name="booking_id" value="<?= $r['booking_id'] ?>">
      <button name="action" value="reject" onclick="return confirm('Reject?')">Reject</button>
    </form>
  </div>
<?php endwhile; ?>
</body></html>
