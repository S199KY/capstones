<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'client_navbar.php';
?>

<style>
    body {
        background: url('bg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: Arial, sans-serif;
    }
    .dashboard-container {
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 10px;
        max-width: 900px;
        margin: 50px auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
    }
    .welcome {
        font-size: 18px;
        text-align: center;
        margin-bottom: 20px;
    }
    .btn-book {
        display: inline-block;
        padding: 10px 20px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
    }
    .btn-book:hover {
        background: #0056b3;
    }
</style>

<div class="dashboard-container">
    <h2>Client Dashboard</h2>
    <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong>!</p>

    <p>You can manage your bookings, upload payment proof, and check your booking status here.</p>

    <div style="text-align:center;">
        <a href="book.php" class="btn-book">Book Now</a>
        <a href="my_bookings.php" class="btn-book" style="background:#28a745;">My Bookings</a>
        <a href="logout.php" class="btn-book" style="background:#dc3545;">Logout</a>
    </div>
</div>

<?php include 'client_footer.php'; ?>
