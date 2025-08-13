<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['new_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $_POST['new_status'] === 'confirmed' ? 'confirmed' : 'pending_payment'; // whitelist statuses

    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $new_status, $booking_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_bookings.php");
    exit();
}

// Fetch bookings with optional filters
$whereClauses = [];
$params = [];
$paramTypes = '';

if (!empty($_GET['status'])) {
    $status = $_GET['status'] === 'confirmed' ? 'confirmed' : 'pending_payment';
    $whereClauses[] = "b.status = ?";
    $params[] = $status;
    $paramTypes .= 's';
}

if (!empty($_GET['ref'])) {
    $whereClauses[] = "b.reference_no LIKE ?";
    $params[] = '%' . $_GET['ref'] . '%';
    $paramTypes .= 's';
}

$whereSql = '';
if ($whereClauses) {
    $whereSql = "WHERE " . implode(' AND ', $whereClauses);
}

$sql = "SELECT b.booking_id, b.event_name, b.event_category, b.status, b.reference_no, b.event_date, b.created_at,
        u.full_name as client_name,
        v.venue_name
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN venues v ON b.venue_id = v.venue_id
    $whereSql
    ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($paramTypes, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Bookings - Gonzaga Riverview Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
        }
        .sidebar {
            width: 220px;
            background-color: #8b6b45;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
            color: #fff;
        }
        .sidebar a {
            color: #f0e6d2;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: background-color 0.3s;
        }
        .sidebar a:hover {
            background-color: #6e5233;
            color: #fff;
        }
        .sidebar h3 {
            padding-left: 20px;
            margin-bottom: 30px;
            font-weight: bold;
        }
        .content {
            margin-left: 240px;
            padding: 30px;
            background: rgba(255, 248, 240, 0.95);
            min-height: 100vh;
        }
        h1 {
            margin-bottom: 30px;
            color: #5a3e1e;
        }
        .btn-status {
            min-width: 110px;
        }
        .btn-confirmed {
            background-color: #b6a37f;
            color: #3e2e1e;
            border: none;
        }
        .btn-confirmed:hover {
            background-color: #8b6b45;
            color: white;
        }
        .btn-pending {
            background-color: #e4d7be;
            color: #3e2e1e;
            border: none;
        }
        .btn-pending:hover {
            background-color: #cbbf9a;
        }
        .filter-form input, .filter-form select {
            max-width: 250px;
            margin-right: 15px;
        }
        .table-responsive {
            max-height: 600px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Gonzaga Riverview</h3>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_bookings.php">Manage Bookings</a>
    <a href="manage_venues.php">Manage Venues</a>
    <a href="manage_addons.php">Manage Add-ons</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="content">
    <h1>Manage Bookings</h1>

    <form method="GET" class="filter-form mb-4 d-flex align-items-center flex-wrap">
        <select name="status" class="form-select" aria-label="Filter by status">
            <option value="">-- Filter by Status --</option>
            <option value="pending_payment" <?= (isset($_GET['status']) && $_GET['status'] === 'pending_payment') ? 'selected' : '' ?>>Pending Payment</option>
            <option value="confirmed" <?= (isset($_GET['status']) && $_GET['status'] === 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
        </select>

        <input type="text" name="ref" placeholder="Reference No." class="form-control" value="<?= isset($_GET['ref']) ? htmlspecialchars($_GET['ref']) : '' ?>">

        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="manage_bookings.php" class="btn btn-light ms-2">Reset</a>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Booking ID</th>
                <th>Client</th>
                <th>Event</th>
                <th>Category</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Status</th>
                <th>Reference No.</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($booking = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $booking['booking_id'] ?></td>
                        <td><?= htmlspecialchars($booking['client_name']) ?></td>
                        <td><?= htmlspecialchars($booking['event_name']) ?></td>
                        <td><?= htmlspecialchars($booking['event_category']) ?></td>
                        <td><?= htmlspecialchars($booking['venue_name']) ?></td>
                        <td><?= $booking['event_date'] ?></td>
                        <td><?= ucfirst($booking['status']) ?></td>
                        <td><?= htmlspecialchars($booking['reference_no']) ?: '<em>Not generated</em>' ?></td>
                        <td><?= $booking['created_at'] ?></td>
                        <td>
                            <a href="booking_details_admin.php?booking_id=<?= $booking['booking_id'] ?>" class="btn btn-sm btn-info mb-1">View</a>

                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                <?php if ($booking['status'] === 'pending_payment'): ?>
                                    <button type="submit" name="new_status" value="confirmed" class="btn btn-sm btn-confirmed btn-status" title="Mark as Confirmed">Confirm</button>
                                <?php else: ?>
                                    <button type="submit" name="new_status" value="pending_payment" class="btn btn-sm btn-pending btn-status" title="Mark as Pending Payment">Mark Pending</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="10" class="text-center">No bookings found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
