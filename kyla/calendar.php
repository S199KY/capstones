<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Booking Calendar - Admin Panel</title>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

<style>
  /* Background and font styling (matching Manage Users) */
  body {
    background: url('bg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Georgia, serif;
    color: #3e2e1e;
    min-height: 100vh;
  }

  /* Leave space for sidebar (adjust if your sidebar width differs) */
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

  /* Calendar container style */
  #calendar {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 15px rgb(182 163 127 / 0.6);
    padding: 15px;
  }

  /* Modal button colors matching Manage Users */
  .modal .btn-success {
      background-color: #b6a37f;
      color: #3e2e1e;
      border: none;
  }
  .modal .btn-success:hover {
      background-color: #8b6b45;
      color: white;
  }
  .modal .btn-primary {
      background-color: #b6a37f;
      color: #3e2e1e;
      border: none;
  }
  .modal .btn-primary:hover {
      background-color: #8b6b45;
      color: white;
  }
  .modal .btn-secondary {
      background-color: #e4d7be;
      color: #3e2e1e;
      border: none;
  }
  .modal .btn-secondary:hover {
      background-color: #cbbf9a;
      color: #3e2e1e;
  }

  /* Modal header */
  .modal-header {
    background-color: #b6a37f;
    color: #3e2e1e;
  }
</style>

</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
  <h1><i class="bi bi-calendar3"></i> Booking Calendar</h1>

  <div id="calendar"></div>
</div>

<!-- Modal for booking details -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bookingModalLabel">Booking Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="bookingDetails">
        Loading...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  let calendarEl = document.getElementById('calendar');

  let calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    editable: true,
    selectable: true,
    eventDurationEditable: false,
    eventStartEditable: true,

    eventDrop: function(info) {
      let bookingId = info.event.id;
      let newDate = info.event.start.toISOString().slice(0,10); // YYYY-MM-DD
      let newTime = info.event.start.toTimeString().slice(0,8); // HH:MM:SS
      
      fetch('update_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          booking_id: bookingId,
          event_date: newDate,
          start_time: newTime
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Booking updated successfully.');
        } else {
          alert('Error updating booking: ' + data.error);
          info.revert();
        }
      })
      .catch(() => {
        alert('Error updating booking');
        info.revert();
      });
    },

    eventClick: function(info) {
      fetch('get_booking_details.php?booking_id=' + info.event.id)
      .then(res => res.text())
      .then(html => {
        document.getElementById('bookingDetails').innerHTML = html;
        let modal = new bootstrap.Modal(document.getElementById('bookingModal'));
        modal.show();
      });
    },

    events: 'get_bookings.php'
  });

  calendar.render();
});
</script>

</body>
</html>
