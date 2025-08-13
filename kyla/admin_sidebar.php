<!-- admin_sidebar.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        font-family: 'Courier New', Courier, monospace;
        margin: 0;
        background-color: #f8f6f2;
    }

    .sidebar {
        height: 100vh;
        width: 240px;
        position: fixed;
        left: 0;
        top: 0;
        background-color: #5C4033; /* Brown */
        color: #fff;
        padding: 20px 0;
        box-shadow: 2px 0 6px rgba(0, 0, 0, 0.1);
    }

    .sidebar h4 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
        text-transform: uppercase;
        font-family: 'Courier New', Courier, monospace;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        font-size: 17px;
        transition: background 0.3s ease;
        font-family: 'Courier New', Courier, monospace;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color: #7b5e45; /* Lighter Brown on hover */
        color: #fff;
        border-left: 4px solid #fff;
    }

    .main-content {
        margin-left: 240px;
        padding: 30px;
        font-family: 'Courier New', Courier, monospace;
    }

    .bi {
        font-size: 16px;
    }
</style>

<div class="sidebar">
    <h4>Admin Panel</h4>
    
    <a href="admin_dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    
    <a href="manage_bookings.php"><i class="bi bi-journal-check"></i> Manage Bookings</a>
    <a href="event.php"><i class="bi bi-calendar-event-fill"></i> Manage Events</a>
    <a href="manage_users.php"><i class="bi bi-people-fill"></i> Manage Users</a>
    <a href="manage_addons.php"><i class="bi bi-building"></i> Manage Addons</a>
    <a href="calendar.php"><i class="bi bi-calendar"></i> Calendar View</a>
    <a href="payment_history.php"><i class="bi bi-credit-card-fill"></i> Payment History</a>
    <a href="generate_reports.php"><i class="bi bi-file-earmark-bar-graph-fill"></i> Generate Reports</a>
    
    <hr style="border-color: rgba(255,255,255,0.2); margin: 10px 0;">
    
    <a href="Notification.php"><i class="bi bi-bell-fill"></i> Notification</a>
    <a href="site_settings.php"><i class="bi bi-gear-fill"></i> Site Settings</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

