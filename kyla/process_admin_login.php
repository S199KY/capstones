<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login_admin.php');
    exit();
}

include 'db_connect.php'; // Your database connection file

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = "Please fill in both email and password.";
    header('Location: login_admin.php');
    exit();
}

// Prepare and execute query to get admin by email
$stmt = $conn->prepare("SELECT admin_id, full_name, password_hash FROM admin WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    if (password_verify($password, $admin['password_hash'])) {
        // Login success - store admin info in session
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['full_name'];

        header('Location: admin_dashboard.php');
        exit();
    }
}

// If we reach here, login failed
$_SESSION['login_error'] = "Invalid email or password.";
header('Location: login_admin.php');
exit();
