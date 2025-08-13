<?php
// book_now.php
session_start();
require 'db_connect.php';

// fetch venues and addons
$venues = $conn->query("SELECT * FROM venues");
$addons = $conn->query("SELECT * FROM addons");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // store booking details in session (do NOT save to DB yet)
    $_SESSION['booking_data'] = [
        'venue_id' => intval($_POST['venue_id']),
        'event_name' => trim($_POST['event_name']),
        'event_category' => trim($_POST['event_category']),
        'event_date' => $_POST['event_date'],
        'start_time' => $_POST['start_time'],
        'hours' => intval($_POST['hours']),
        'guest_count' => intval($_POST['guest_count']),
        'addons' => $_POST['addons'] ?? []
    ];

    header("Location: account_check.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Book Now</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: url('bc.jpg') no-repeat center center fixed;
      background-size: cover;
      font-family: Arial, sans-serif;
      min-height: 100vh;
      color: #3e2e1e;
      padding: 0;
      margin: 0;
    }

    .booking-container {
      background: rgba(255, 255, 255, 0.9);
      max-width: 480px;
      margin: 80px auto 60px auto;
      padding: 30px 30px 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }

    .booking-container h1 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
      color: #3e2e1e;
      font-size: 1.8rem;
    }

    label {
      font-weight: 600;
      margin-top: 12px;
    }

    select, input[type="text"], input[type="date"], input[type="time"], input[type="number"] {
      border-radius: 5px;
      border: 1px solid #ccc;
      padding: 8px 12px;
      width: 100%;
      box-sizing: border-box;
      font-size: 1rem;
      margin-top: 6px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      margin-bottom: 25px;
    }

    table th, table td {
      padding: 8px 10px;
      border: 1px solid #ddd;
      text-align: left;
      vertical-align: middle;
      font-size: 0.9rem;
    }

    .addon-qty {
      width: 60px;
      border-radius: 5px;
      padding: 5px 8px;
      border: 1px solid #ccc;
    }

    h3 {
      margin-top: 30px;
      margin-bottom: 15px;
      font-weight: 700;
      color: #3e2e1e;
      text-align: center;
      font-size: 1.4rem;
    }

    .summary {
      font-size: 1.1rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    button[type="submit"] {
      display: block;
      width: 100%;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 12px 0;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
      background-color: #0056b3;
    }
  </style>

  <script>
    function updateSummary() {
      let venueSel = document.getElementById('venue_id');
      let venuePrice = parseFloat(venueSel.selectedOptions[0]?.dataset.price || 0);
      let guests = parseInt(document.getElementById('guest_count').value)||0;
      let hours = parseInt(document.getElementById('hours').value)||1;
      let total = venuePrice * hours;

      document.querySelectorAll('.addon-qty').forEach(function(el){
        let price = parseFloat(el.dataset.price)||0;
        let qty = parseInt(el.value)||0;
        total += price * qty;
      });

      let guestLimit = parseInt(venueSel.selectedOptions[0]?.dataset.limit || 0);
      let extra = parseFloat(venueSel.selectedOptions[0]?.dataset.extra || 0);
      if(guestLimit > 0 && guests > guestLimit) total += (guests - guestLimit) * extra;

      document.getElementById('summary_total').innerText = total.toFixed(2);
    }

    document.addEventListener('DOMContentLoaded', function() {
      updateSummary();
    });
  </script>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="booking-container">
  <h1>Step 1 — Choose event & add-ons</h1>

  <form method="post" oninput="updateSummary()">
    <label for="venue_id">Venue</label>
    <select name="venue_id" id="venue_id" required>
      <option value="">— Select venue —</option>
      <?php while($v = $venues->fetch_assoc()): ?>
        <option value="<?= $v['venue_id'] ?>"
                data-price="<?= $v['base_price'] ?>"
                data-limit="<?= $v['guest_limit'] ?>"
                data-extra="<?= $v['extra_guest_price'] ?>">
          <?= htmlspecialchars($v['venue_name']) ?> — ₱<?= number_format($v['base_price'],2) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label for="event_name">Event name</label>
    <input type="text" name="event_name" id="event_name" required>

    <label for="event_category">Category</label>
    <input type="text" name="event_category" id="event_category" placeholder="Wedding, Birthday..." required>

    <label for="event_date">Date</label>
    <input type="date" name="event_date" id="event_date" required>

    <label for="start_time">Start time</label>
    <input type="time" name="start_time" id="start_time" required>

    <label for="hours">Hours</label>
    <input type="number" name="hours" id="hours" min="1" value="1" required>

    <label for="guest_count">Guest count</label>
    <input type="number" name="guest_count" id="guest_count" min="1" value="1" required>

    <h3>Add-ons</h3>
    <table>
      <thead>
        <tr>
          <th>Add-on</th>
          <th>Price</th>
          <th>Qty</th>
        </tr>
      </thead>
      <tbody>
      <?php while($a = $addons->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($a['addon_name']) ?></td>
          <td>₱<?= number_format($a['price_per_unit'],2) ?>/<?= htmlspecialchars($a['unit']) ?></td>
          <td>
            <input type="number" name="addons[<?= $a['addon_id'] ?>]" class="addon-qty"
                   data-price="<?= $a['price_per_unit'] ?>" min="0" value="0">
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <div class="summary">
      Total: ₱<span id="summary_total">0.00</span>
    </div>

    <button type="submit">Continue → Account</button>
  </form>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
