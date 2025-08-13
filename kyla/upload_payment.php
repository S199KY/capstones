<?php
// upload_payment.php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['booking_data'])) {
    die("Booking session expired. Start over.");
}
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to upload payment.");
}

$bd = $_SESSION['booking_data'];
$user_id = $_SESSION['user_id'];
$total_price = floatval($_POST['calc_total']);

// handle file upload
if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
    die("Upload failed. Error: " . ($_FILES['proof']['error'] ?? 'no file'));
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
$origName = basename($_FILES['proof']['name']);
$ext = pathinfo($origName, PATHINFO_EXTENSION);
$filename = uniqid('proof_') . '.' . $ext;
$target = $uploadDir . '/' . $filename;

if (!move_uploaded_file($_FILES['proof']['tmp_name'], $target)) {
    die("Failed to save uploaded file.");
}

// Insert booking (now finalize booking)
$stmt = $conn->prepare("INSERT INTO bookings (user_id, venue_id, event_name, event_category, event_date, start_time, hours, guest_count, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending_validation')");
$stmt->bind_param("iissssiid", $user_id, $bd['venue_id'], $bd['event_name'], $bd['event_category'], $bd['event_date'], $bd['start_time'], $bd['hours'], $bd['guest_count'], $total_price);
if (!$stmt->execute()) {
    die("DB error creating booking: " . $stmt->error);
}
$booking_id = $stmt->insert_id;
$stmt->close();

// Insert booking_addons
if (!empty($bd['addons'])) {
    foreach($bd['addons'] as $aid => $qty) {
        $qty = intval($qty);
        if ($qty <= 0) continue;
        $stmt = $conn->prepare("SELECT price_per_unit FROM addons WHERE addon_id = ?");
        $stmt->bind_param("i", $aid);
        $stmt->execute();
        $a = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $price = floatval($a['price_per_unit']);
        $subtotal = $price * $qty;
        $ins = $conn->prepare("INSERT INTO booking_addons (booking_id, addon_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
        $ins->bind_param("iiid", $booking_id, $aid, $qty, $subtotal);
        $ins->execute();
        $ins->close();
    }
}

// Insert payment record
$ins = $conn->prepare("INSERT INTO payments (booking_id, filename, status) VALUES (?, ?, 'pending')");
$ins->bind_param("is", $booking_id, $filename);
$ins->execute();
$ins->close();

// clear session booking data
unset($_SESSION['booking_data']);

// Redirect to success page (booking exists now)
header("Location: booking_success.php?booking_id=" . $booking_id);
exit;
