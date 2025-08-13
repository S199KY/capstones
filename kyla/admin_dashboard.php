<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Fetch admin info
$admin_id = $_SESSION['admin_id'];
$stmt = $conn->prepare("SELECT full_name FROM admin WHERE admin_id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($admin_name);
$stmt->fetch();
$stmt->close();

// Fetch booking statistics for pending_payment and confirmed
$totalBookings = 0;
$pendingPayment = 0;
$confirmed = 0;

$sql = "SELECT 
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'pending_payment' THEN 1 ELSE 0 END) AS pending_payment,
            SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed
        FROM bookings";

$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $totalBookings = $row['total'] ?? 0;
    $pendingPayment = $row['pending_payment'] ?? 0;
    $confirmed = $row['confirmed'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- same head as before -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - Gonzaga Riverview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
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
        .card {
            background-color: #d9cbbf;
            border-radius: 12px;
            color: #3e2e1e;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            transition: transform 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card .card-body {
            padding: 30px;
            font-weight: 600;
            font-size: 1.5rem;
            text-align: center;
        }
        .logout-btn {
            background-color: #6e5233;
            border: none;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            float: right;
            margin-right: 20px;
            margin-top: 10px;
        }
        .logout-btn:hover {
            background-color: #4e3a21;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <form action="admin_logout.php" method="POST" style="float: right;">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
    <h1>Welcome, <?= htmlspecialchars($admin_name) ?>!</h1>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    Total Bookings<br>
                    <span><?= $totalBookings ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="background-color: #e4d7be;">
                <div class="card-body">
                    Pending Payment<br>
                    <span><?= $pendingPayment ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="background-color: #b6a37f;">
                <div class="card-body">
                    Confirmed Bookings<br>
                    <span><?= $confirmed ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
