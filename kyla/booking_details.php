<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php'; // DB connection file
$user_id = $_SESSION['user_id'];

if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    die("Invalid booking ID.");
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking and venue info
$sql = "SELECT b.*, v.venue_name FROM bookings b 
        JOIN venues v ON b.venue_id = v.venue_id 
        WHERE b.booking_id = ? AND b.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Booking not found or you do not have permission to view this booking.");
}

// Fetch addons for this booking
$sql_addons = "SELECT ba.quantity, ba.subtotal, a.addon_name, a.price_per_unit, a.unit
               FROM booking_addons ba
               JOIN addons a ON ba.addon_id = a.addon_id
               WHERE ba.booking_id = ?";
$stmt_addons = $conn->prepare($sql_addons);
$stmt_addons->bind_param("i", $booking_id);
$stmt_addons->execute();
$addons_result = $stmt_addons->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Booking Details - Gonzaga Riverview</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e; /* rustic brownish */
        }
        .content-container {
            background: rgba(255, 248, 240, 0.95);
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            max-width: 900px;
            box-shadow: 0 4px 15px rgba(62, 46, 30, 0.3);
        }
        h2 {
            color: #5a3e1e;
            margin-bottom: 20px;
        }
        .table thead {
            background-color: #8b6b45;
            color: #fff;
        }
        .btn-back {
            background-color: #8b6b45;
            color: white;
            border-radius: 5px;
        }
        .btn-back:hover {
            background-color: #6e5233;
            color: white;
        }
        .btn-upload {
            background-color: #a0784c;
            color: white;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn-upload:hover {
            background-color: #7b5d33;
            color: white;
        }
    </style>
</head>
<body>

<?php include 'client_navbar.php'; ?>

<div class="content-container shadow">
    <h2>Booking Details</h2>

    <table class="table">
        <tbody>
            <tr>
                <th>Booking ID</th>
                <td><?= htmlspecialchars($booking['booking_id']) ?></td>
            </tr>
            <tr>
                <th>Event Name</th>
                <td><?= htmlspecialchars($booking['event_name']) ?></td>
            </tr>
            <tr>
                <th>Category</th>
                <td><?= htmlspecialchars($booking['event_category']) ?></td>
            </tr>
            <tr>
                <th>Venue</th>
                <td><?= htmlspecialchars($booking['venue_name']) ?></td>
            </tr>
            <tr>
                <th>Date</th>
                <td><?= htmlspecialchars($booking['event_date']) ?></td>
            </tr>
            <tr>
                <th>Start Time</th>
                <td><?= htmlspecialchars($booking['start_time']) ?></td>
            </tr>
            <tr>
                <th>Duration (hours)</th>
                <td><?= htmlspecialchars($booking['hours']) ?></td>
            </tr>
            <tr>
                <th>Guest Count</th>
                <td><?= htmlspecialchars($booking['guest_count']) ?></td>
            </tr>
            <tr>
                <th>Total Price</th>
                <td>₱<?= number_format($booking['total_price'], 2) ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?= ucfirst(htmlspecialchars($booking['status'])) ?></td>
            </tr>
            <tr>
                <th>Reference Number</th>
                <td><?= htmlspecialchars($booking['reference_no']) ?: '<em>Not generated yet</em>' ?></td>
            </tr>
            <tr>
                <th>Created At</th>
                <td><?= htmlspecialchars($booking['created_at']) ?></td>
            </tr>
        </tbody>
    </table>

    <h4>Add-ons</h4>
    <?php if ($addons_result->num_rows > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Add-on Name</th>
                <th>Price per Unit</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($addon = $addons_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($addon['addon_name']) ?></td>
                <td>₱<?= number_format($addon['price_per_unit'], 2) ?> / <?= htmlspecialchars($addon['unit']) ?></td>
                <td><?= htmlspecialchars($addon['quantity']) ?></td>
                <td>₱<?= number_format($addon['subtotal'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No add-ons selected for this booking.</p>
    <?php endif; ?>

    <a href="my_bookings.php" class="btn btn-back mt-3">Back to My Bookings</a>

    <?php if (strtolower($booking['status']) === 'pending_payment'): ?>
        <!-- Upload Proof of Payment Button -->
        <button type="button" class="btn btn-upload" data-bs-toggle="modal" data-bs-target="#uploadProofModal">
            Upload Proof of Payment
        </button>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

<!-- Upload Proof of Payment Modal -->
<div class="modal fade" id="uploadProofModal" tabindex="-1" aria-labelledby="uploadProofModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="upload_proof.php" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="uploadProofModalLabel">Upload Proof of Payment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
          <div class="mb-3">
              <label for="payment_proof" class="form-label">Select File</label>
              <input type="file" class="form-control" id="payment_proof" name="payment_proof" accept="image/*,application/pdf" required>
          </div>
          <small class="text-muted">Accepted formats: JPG, PNG, PDF. Max size: 5MB.</small>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-upload">Upload</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
