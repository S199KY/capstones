<?php
// login_process.php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit('Invalid');

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT user_id, full_name, password_hash FROM users WHERE email = ?");
$stmt->bind_param("s",$email);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password_hash'])) {
    die("Invalid credentials. <a href='account_check.php'>Back</a>");
}

// set session
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['user_name'] = $user['full_name'];

// redirect to payment instructions
header("Location: payment_instructions.php");
exit;
