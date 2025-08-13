<?php
// register_process.php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit('Invalid');

$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$password = $_POST['password'];

if (empty($full_name) || empty($email) || empty($password)) {
    die("Fill all fields.");
}

// check existing email
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$stmt->bind_param("s",$email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    die("Email already registered. Please login.");
}
$stmt->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $full_name, $email, $hash);
if (!$stmt->execute()) {
    die("Registration failed: " . $stmt->error);
}
$user_id = $stmt->insert_id;
$stmt->close();

// log user in
$_SESSION['user_id'] = $user_id;
$_SESSION['user_name'] = $full_name;

// redirect to payment instructions
header("Location: payment_instructions.php");
exit;
