<?php
session_start();
include 'navbar.php';
?>

<style>
    body {
        background: url('bc.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: Arial, sans-serif;
    }
    .login-container {
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 10px;
        max-width: 400px;
        margin: 80px auto;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }
    .login-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    .form-control {
        border-radius: 5px;
    }
    .btn-login {
        width: 100%;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 10px;
        font-size: 16px;
    }
    .btn-login:hover {
        background-color: #0056b3;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="login-container">
    <h2>Login</h2>
    <form action="process_login.php" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username / Email</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="mt-3 text-center">
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

<?php include 'footer.php'; ?>
