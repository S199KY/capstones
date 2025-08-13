<?php
// account_check.php
session_start();
if (!isset($_SESSION['booking_data'])) {
    header("Location: book_now.php");
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Account Check</title></head>
<body>
  <h1>Step 2 — Account</h1>

  <p>If you already have an account, login below. Otherwise register.</p>

  <h3>Login</h3>
  <form method="post" action="login_process.php">
    <label>Email</label><br><input type="email" name="email" required><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
  </form>

  <hr>

  <h3>Register</h3>
  <form method="post" action="register_process.php">
    <label>Full name</label><br><input type="text" name="full_name" required><br>
    <label>Email</label><br><input type="email" name="email" required><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <button type="submit">Create account</button>
  </form>

  <p><a href="book_now.php">← Back to booking details</a></p>
</body>
</html>
