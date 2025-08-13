<?php
session_start();
include 'navbar.php';
include 'db_connect.php';

$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $message = trim($_POST['message']);

    // Check if already sent
    $stmt = $conn->prepare("SELECT COUNT(*) FROM messages WHERE sender_type='guest' AND guest_email=?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        $error = "You have already sent a message. Please wait for a reply.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (sender_type, guest_name, guest_email, guest_address, message_text) VALUES ('guest', ?, ?, ?, ?)");
        $stmt->bind_param('ssss', $name, $email, $address, $message);
        if ($stmt->execute()) {
            $messageSent = true;
        } else {
            $error = "Failed to send message.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Contact Us - Guest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: url('bc.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #3e2e1e;
        }
        .main-container {
            background: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin: 80px auto 60px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #3e2e1e;
            font-weight: 700;
        }
        form label {
            font-weight: 600;
            color: #3e2e1e;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1.5px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        button[type="submit"] {
            display: block;
            margin: 0 auto;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 60px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            width: fit-content;
            transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        p.message {
            max-width: 500px;
            margin: 15px auto;
            font-weight: 600;
            text-align: center;
        }
        p.error {
            color: #d9534f; /* bootstrap danger color */
        }
        p.success {
            color: #28a745; /* bootstrap success color */
        }
    </style>
</head>
<body>

<div class="main-container">
    <h2>Contact Us (Guest)</h2>

    <?php if (isset($error)): ?>
        <p class="message error"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($messageSent): ?>
        <p class="message success">Message sent successfully!</p>
    <?php endif; ?>

    <form method="POST" action="contact_now.php">
        <label for="name">Name:</label>
        <input id="name" type="text" name="name" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">

        <label for="email">Email:</label>
        <input id="email" type="email" name="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

        <label for="address">Address:</label>
        <input id="address" type="text" name="address" required value="<?= isset($address) ? htmlspecialchars($address) : '' ?>">

        <label for="message">Message:</label>
        <textarea id="message" name="message" required><?= isset($message) ? htmlspecialchars($message) : '' ?></textarea>

        <button type="submit">Send Message</button>
    </form>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
