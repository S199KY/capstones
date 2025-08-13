<?php
session_start();
include 'db_connect.php'; // your database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (empty($full_name)) {
        $errors[] = "Full name is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT admin_id FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = "Email is already registered.";
    }
    $stmt->close();

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin (full_name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $full_name, $email, $password_hash);
        if ($stmt->execute()) {
            $_SESSION['admin_registered'] = "Admin registered successfully. You can now login.";
            header("Location: login_admin.php");
            exit();
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Admin - Gonzaga Riverview</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f2e7; }
        .container { max-width: 400px; margin: 60px auto; background: #fff8f0; padding: 30px; border-radius: 10px; box-shadow: 0 3px 12px rgba(0,0,0,0.2); }
        h2 { text-align: center; color: #6e5233; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 8px; margin: 8px 0; border: 1px solid #d1c4b2; border-radius: 5px;
        }
        button {
            background-color: #8b6b45; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px;
            font-size: 16px; cursor: pointer;
        }
        button:hover {
            background-color: #6e5233;
        }
        .errors {
            background: #f8d7da; color: #842029; padding: 10px; border-radius: 5px; margin-bottom: 15px;
        }
        .success {
            background: #d1e7dd; color: #0f5132; padding: 10px; border-radius: 5px; margin-bottom: 15px;
        }
        a { color: #6e5233; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <h2>Register New Admin</h2>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= isset($full_name) ? htmlspecialchars($full_name) : '' ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <p style="text-align:center; margin-top: 15px;">
        Already have an admin account? <a href="login_admin.php">Login here</a>
    </p>
</div>

</body>
</html>
