<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'client_navbar.php';
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT b.booking_id, b.event_name, b.event_category, v.venue_name, 
               b.event_date, b.start_time, b.hours, b.guest_count, 
               b.total_price, b.status, b.reference_no, b.created_at
        FROM bookings b
        JOIN venues v ON b.venue_id = v.venue_id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

function statusBadge($status) {
    $status = strtolower($status);
    switch ($status) {
        case 'approved':
            return '<span class="badge badge-approved">Approved</span>';
        case 'pending':
            return '<span class="badge badge-pending">Pending</span>';
        case 'rejected':
            return '<span class="badge badge-rejected">Rejected</span>';
        default:
            return '<span class="badge badge-default">' . htmlspecialchars($status) . '</span>';
    }
}
?>

<!-- Google Fonts: Rustic vibes -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Roboto&display=swap" rel="stylesheet">

<style>
  body {
    background: url('bg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Roboto', sans-serif;
  }
  .container-custom {
    background: rgba(250, 245, 235, 0.95); /* warm cream */
    padding: 30px;
    margin: 40px auto;
    max-width: 1100px;
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(101, 67, 33, 0.5); /* soft brown shadow */
  }
  h2 {
    font-family: 'Playfair Display', serif;
    color: #6b4c3b; /* rustic brown */
    text-align: center;
    margin-bottom: 2rem;
  }
  .row {
    gap: 20px;
  }
  .card-booking {
    background: #f3e8dc; /* light parchment */
    border: 2px solid #a9746e; /* muted rose brown */
    border-radius: 14px;
    box-shadow: 0 6px 10px rgba(101, 67, 33, 0.3);
    transition: transform 0.3s ease;
    font-size: 0.95rem;
  }
  .card-booking:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(101, 67, 33, 0.5);
  }
  .card-header {
    font-family: 'Playfair Display', serif;
    background: #a9746e;
    color: #fff6f2;
    font-size: 1.3rem;
    padding: 15px 20px;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
    text-align: center;
  }
  .card-body p {
    color: #5b4636;
    margin: 6px 0;
  }
  .btn-rustic {
    display: block;
    width: 100%;
    background-color: #6b4c3b;
    color: #fff6f2;
    border: none;
    border-radius: 10px;
    padding: 10px;
    font-weight: 600;
    font-family: 'Playfair Display', serif;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: background-color 0.3s ease;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
  }
  .btn-rustic:hover {
    background-color: #8c6f58;
  }
  .badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 700;
  }
  .badge-approved {
    background-color: #6b8e23; /* olive green */
    color: #f5f5dc; /* beige */
  }
  .badge-pending {
    background-color: #d4a373; /* soft orange/brown */
    color: #4b2e05; /* dark brown */
  }
  .badge-rejected {
    background-color: #a33e2d; /* dark rustic red */
    color: #f0e6d2; /* pale beige */
  }
  .badge-default {
    background-color: #7e6a54;
    color: #f3e8dc;
  }
</style>

<div class="container container-custom">
    <h2>My Bookings</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3">
            <?php while ($row = $result->fetch_assoc()):
                $dateFormatted = date("M d, Y", strtotime($row['event_date']));
                $createdFormatted = date("M d, Y H:i", strtotime($row['created_at']));
                $startTimeFormatted = date("h:i A", strtotime($row['start_time']));
            ?>
            <div class="col">
                <div class="card card-booking">
                    <div class="card-header">
                        <?= htmlspecialchars($row['event_name']); ?>
                    </div>
                    <div class="card-body">
                        <p><strong>Category:</strong> <?= htmlspecialchars($row['event_category']); ?></p>
                        <p><strong>Venue:</strong> <?= htmlspecialchars($row['venue_name']); ?></p>
                        <p><strong>Date:</strong> <?= $dateFormatted; ?></p>
                        <p><strong>Start Time:</strong> <?= $startTimeFormatted; ?></p>
                        <p><strong>Duration:</strong> <?= $row['hours']; ?> hour(s)</p>
                        <p><strong>Guests:</strong> <?= $row['guest_count']; ?></p>
                        <p><strong>Total Price:</strong> ₱<?= number_format($row['total_price'], 2); ?></p>
                        <p><strong>Status:</strong> <?= statusBadge($row['status']); ?></p>
                        <p><strong>Reference No.:</strong> <?= htmlspecialchars($row['reference_no']); ?></p>
                        <p><small><em>Booked on <?= $createdFormatted; ?></em></small></p>
                        <a href="booking_details.php?booking_id=<?= $row['booking_id']; ?>" class="btn-rustic">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center fs-5 mt-4" style="color:#6b4c3b;">You have no bookings yet.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
