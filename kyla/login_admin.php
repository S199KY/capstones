<?php
session_start();

// If already logged in, redirect to admin dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: admin_dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Login - Gonzaga Riverview</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: url('bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
    .login-container {
        max-width: 400px;
        margin: 80px auto;
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 8px;
        margin: 10px 0 15px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }
    button {
        width: 100%;
        padding: 10px;
        background-color: #8b6b45;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #6e5233;
    }
    .error {
        color: red;
        margin-bottom: 15px;
        text-align: center;
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>
    <?php
    if (isset($_SESSION['login_error'])) {
        echo '<p class="error">'.htmlspecialchars($_SESSION['login_error']).'</p>';
        unset($_SESSION['login_error']);
    }
    ?>
    <form action="process_admin_login.php" method="POST" autocomplete="off">
        <input type="email" name="email" placeholder="Email" required autofocus />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
