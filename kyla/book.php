<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "capstone");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch venues and addons for selection
$venues = $conn->query("SELECT * FROM venues");
$addons = $conn->query("SELECT * FROM addons");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $venue_id = intval($_POST['venue_id']);
    $event_name = trim($_POST['event_name']);
    $event_category = trim($_POST['event_category']);
    $event_date = $_POST['event_date'];
    $start_time = $_POST['start_time'];
    $hours = intval($_POST['hours']);
    $guest_count = intval($_POST['guest_count']);
    $total_price = floatval($_POST['total_price']);

    // Insert booking
    $stmt = $conn->prepare("INSERT INTO bookings 
        (user_id, venue_id, event_name, event_category, event_date, start_time, hours, guest_count, total_price) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissssiid", $user_id, $venue_id, $event_name, $event_category, $event_date, $start_time, $hours, $guest_count, $total_price);
    $stmt->execute();
    $booking_id = $stmt->insert_id;
    $stmt->close();

    // Insert add-ons
    if (!empty($_POST['addons'])) {
        foreach ($_POST['addons'] as $addon_id => $quantity) {
            $quantity = intval($quantity);
            if ($quantity > 0) {
                $addon_price = floatval($_POST['addon_price'][$addon_id]);
                $subtotal = $addon_price * $quantity;
                $stmt = $conn->prepare("INSERT INTO booking_addons (booking_id, addon_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $booking_id, $addon_id, $quantity, $subtotal);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    header("Location: booking_success.php?booking_id=" . $booking_id);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Your Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #3e2e1e;
        }
        .booking-container {
            background: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 60px auto 60px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            color: #3e2e1e;
        }
        label {
            font-weight: 600;
        }
        input[type="text"],
        input[type="date"],
        input[type="time"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px 12px;
            margin-top: 5px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="time"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        table th {
            background-color: #f9f9f9;
            font-weight: 700;
        }
        .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: block;
            margin: 0 auto;
            transition: background-color 0.3s ease;
            width: 100%;
            max-width: 300px;
        }
        .btn-submit:hover {
            background-color: #0056b3;
        }
        .summary {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.2rem;
            text-align: center;
            margin-bottom: 20px;
            color: #3e2e1e;
        }
    </style>

    <script>
        function updateSummary() {
            let venueSelect = document.getElementById('venue_id');
            let selectedOption = venueSelect.selectedOptions[0];
            let venuePrice = parseFloat(selectedOption?.dataset.price) || 0;
            let guestLimit = parseInt(selectedOption?.dataset.limit) || 0;
            let extraPrice = parseFloat(selectedOption?.dataset.extra) || 0;

            let guests = parseInt(document.getElementById('guest_count').value) || 0;
            let total = venuePrice;

            if (guests > guestLimit) {
                total += (guests - guestLimit) * extraPrice;
            }

            document.querySelectorAll('.addon-qty').forEach(function(input) {
                let qty = parseInt(input.value) || 0;
                let price = parseFloat(input.dataset.price) || 0;
                total += qty * price;
            });

            document.getElementById('total_price').value = total.toFixed(2);
            document.getElementById('summary_total').innerText = total.toFixed(2);
        }
        window.addEventListener('DOMContentLoaded', updateSummary);
    </script>
</head>
<body>

<?php include 'client_navbar.php'; ?>

<div class="booking-container">
    <h2>Book Your Event</h2>

    <form method="POST" oninput="updateSummary()">
        <label for="venue_id">Choose Venue:</label>
        <select name="venue_id" id="venue_id" required>
            <option value="">Select Venue</option>
            <?php while ($venue = $venues->fetch_assoc()) { ?>
                <option value="<?= $venue['venue_id'] ?>" 
                    data-price="<?= $venue['base_price'] ?>" 
                    data-limit="<?= $venue['guest_limit'] ?>"
                    data-extra="<?= $venue['extra_guest_price'] ?>">
                    <?= htmlspecialchars($venue['venue_name']) ?> - ₱<?= number_format($venue['base_price'], 2) ?>
                </option>
            <?php } ?>
        </select>

        <label for="event_name">Event Name:</label>
        <input type="text" name="event_name" id="event_name" required>

        <label for="event_category">Category:</label>
        <input type="text" name="event_category" id="event_category" placeholder="Wedding, Birthday, etc." required>

        <label for="event_date">Date:</label>
        <input type="date" name="event_date" id="event_date" required>

        <label for="start_time">Start Time:</label>
        <input type="time" name="start_time" id="start_time" required>

        <label for="hours">Hours:</label>
        <input type="number" name="hours" id="hours" min="1" required>

        <label for="guest_count">Guest Count:</label>
        <input type="number" name="guest_count" id="guest_count" min="1" required>

        <h3>Add-ons</h3>
        <table>
            <thead>
                <tr><th>Add-on</th><th>Price (₱)</th><th>Quantity</th></tr>
            </thead>
            <tbody>
            <?php
            // Reset addons result pointer to start
            $addons->data_seek(0);
            while ($addon = $addons->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($addon['addon_name']) ?></td>
                    <td><?= number_format($addon['price_per_unit'], 2) ?></td>
                    <td>
                        <input type="number" name="addons[<?= $addon['addon_id'] ?>]" 
                               class="addon-qty" 
                               data-price="<?= $addon['price_per_unit'] ?>" 
                               min="0" value="0">
                        <input type="hidden" name="addon_price[<?= $addon['addon_id'] ?>]" value="<?= $addon['price_per_unit'] ?>">
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

        <div class="summary">
            Booking Total: ₱<span id="summary_total">0.00</span>
        </div>

        <input type="hidden" name="total_price" id="total_price" value="0">

        <button type="submit" class="btn-submit">Confirm Booking</button>
    </form>
</div>

<?php include 'client_footer.php'; ?>

</body>
</html>
