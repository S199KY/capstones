<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
    die("Invalid booking ID.");
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking and venue info, also join user info for client name/email
$sql = "SELECT b.*, v.venue_name, u.full_name as client_name, u.email as client_email
        FROM bookings b
        JOIN venues v ON b.venue_id = v.venue_id
        JOIN users u ON b.user_id = u.user_id
        WHERE b.booking_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("Booking not found.");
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

// Handle POST actions: generate reference or confirm payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['generate_ref'])) {
        // Generate random reference number (e.g., 8 chars alphanumeric)
        $ref = strtoupper(bin2hex(random_bytes(4)));

        $update = $conn->prepare("UPDATE bookings SET reference_no = ? WHERE booking_id = ?");
        $update->bind_param("si", $ref, $booking_id);
        $update->execute();
        $update->close();

        header("Location: booking_details_admin.php?booking_id=" . $booking_id);
        exit();
    }

    if (isset($_POST['confirm_payment'])) {
        $update = $conn->prepare("UPDATE bookings SET status = 'confirmed' WHERE booking_id = ?");
        $update->bind_param("i", $booking_id);
        $update->execute();
        $update->close();

        header("Location: booking_details_admin.php?booking_id=" . $booking_id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Booking Details (Admin) - Gonzaga Riverview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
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
        .btn-back {
            background-color: #8b6b45;
            color: white;
            border-radius: 5px;
            margin-right: 10px;
        }
        .btn-back:hover {
            background-color: #6e5233;
            color: white;
        }
        .btn-action {
            background-color: #b6a37f;
            color: #3e2e1e;
            border: none;
            margin-top: 10px;
            margin-right: 10px;
        }
        .btn-action:hover {
            background-color: #8b6b45;
            color: white;
        }
        .table thead {
            background-color: #8b6b45;
            color: #fff;
        }
        .status-pending {
            color: #a0522d;
            font-weight: bold;
        }
        .status-confirmed {
            color: #2e8b57;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content-container shadow">
    <h2>Booking Details (Admin)</h2>

    <table class="table">
        <tbody>
            <tr><th>Booking ID</th><td><?= htmlspecialchars($booking['booking_id']) ?></td></tr>
            <tr><th>Client Name</th><td><?= htmlspecialchars($booking['client_name']) ?></td></tr>
            <tr><th>Client Email</th><td><?= htmlspecialchars($booking['client_email']) ?></td></tr>
            <tr><th>Event Name</th><td><?= htmlspecialchars($booking['event_name']) ?></td></tr>
            <tr><th>Category</th><td><?= htmlspecialchars($booking['event_category']) ?></td></tr>
            <tr><th>Venue</th><td><?= htmlspecialchars($booking['venue_name']) ?></td></tr>
            <tr><th>Date</th><td><?= htmlspecialchars($booking['event_date']) ?></td></tr>
            <tr><th>Start Time</th><td><?= htmlspecialchars($booking['start_time']) ?></td></tr>
            <tr><th>Duration (hours)</th><td><?= htmlspecialchars($booking['hours']) ?></td></tr>
            <tr><th>Guest Count</th><td><?= htmlspecialchars($booking['guest_count']) ?></td></tr>
            <tr><th>Total Price</th><td>₱<?= number_format($booking['total_price'], 2) ?></td></tr>
            <tr>
                <th>Status</th>
                <td class="<?= $booking['status'] === 'confirmed' ? 'status-confirmed' : 'status-pending' ?>">
                    <?= ucfirst(htmlspecialchars($booking['status'])) ?>
                </td>
            </tr>
            <tr>
                <th>Reference Number</th>
                <td>
                    <?= htmlspecialchars($booking['reference_no']) ?: '<em>Not generated yet</em>' ?>
                </td>
            </tr>
            <tr><th>Created At</th><td><?= htmlspecialchars($booking['created_at']) ?></td></tr>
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

    <form method="POST" class="d-flex flex-wrap">
        <?php if (!$booking['reference_no']): ?>
            <button type="submit" name="generate_ref" class="btn btn-action">Generate Reference Number</button>
        <?php endif; ?>

        <?php if ($booking['status'] !== 'confirmed'): ?>
            <button type="submit" name="confirm_payment" class="btn btn-action">Mark as Confirmed</button>
        <?php endif; ?>
    </form>

    <a href="manage_bookings.php" class="btn btn-back mt-3">Back to Manage Bookings</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
