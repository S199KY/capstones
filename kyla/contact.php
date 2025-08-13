<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'client_navbar.php';
include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$messageSent = false;
$error = '';

// Handle new message submission by client
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);
    if ($message !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (sender_type, sender_id, message_text) VALUES ('client', ?, ?)");
        $stmt->bind_param('is', $user_id, $message);
        if ($stmt->execute()) {
            $messageSent = true;
        } else {
            $error = "Failed to send message.";
        }
        $stmt->close();
    } else {
        $error = "Message cannot be empty.";
    }
}

// Fetch client messages and replies
$stmt = $conn->prepare("SELECT message_id, message_text, reply_text, created_at FROM messages WHERE sender_type='client' AND sender_id=? ORDER BY created_at DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Support (Client)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #3e2e1e;
        }
        .container-contact {
            background: rgba(255, 255, 255, 0.95);
            max-width: 700px;
            margin: 60px auto 60px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            color: #3e2e1e;
        }
        label {
            font-weight: 600;
        }
        textarea {
            width: 100%;
            padding: 12px 15px;
            margin-top: 5px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 1rem;
            box-sizing: border-box;
            resize: vertical;
            min-height: 120px;
            transition: border-color 0.3s ease;
        }
        textarea:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn-send {
            background-color: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: block;
            margin: 0 auto 30px auto;
            transition: background-color 0.3s ease;
            width: 100%;
            max-width: 300px;
        }
        .btn-send:hover {
            background-color: #0056b3;
        }
        .alert {
            max-width: 400px;
            margin: 0 auto 20px auto;
            text-align: center;
            font-weight: 600;
            border-radius: 6px;
            padding: 10px 15px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }
        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }
        ul.message-list {
            list-style-type: none;
            padding: 0;
            max-height: 350px;
            overflow-y: auto;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }
        ul.message-list li {
            padding: 15px 10px;
            border-bottom: 1px solid #eee;
        }
        ul.message-list li:last-child {
            border-bottom: none;
        }
        .msg-date {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 6px;
        }
        .msg-text {
            font-size: 1rem;
            margin-bottom: 6px;
            white-space: pre-wrap;
        }
        .msg-reply {
            font-size: 0.95rem;
            color: #0a58ca;
            font-style: italic;
        }
        .msg-reply.empty {
            color: #999;
            font-style: normal;
        }
        @media (max-width: 768px) {
            .container-contact {
                margin: 20px 15px;
                padding: 25px 20px;
            }
            .btn-send {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container-contact">
    <h2>Contact Support (Client)</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($messageSent): ?>
        <div class="alert alert-success">Message sent successfully!</div>
    <?php endif; ?>

    <form method="POST" action="contact.php" novalidate>
        <label for="message">Your Message:</label>
        <textarea id="message" name="message" required></textarea>
        <button type="submit" class="btn-send">Send Message</button>
    </form>

    <h3>Your Messages & Replies</h3>

    <?php if (count($messages) === 0): ?>
        <p>No messages found.</p>
    <?php else: ?>
        <ul class="message-list">
            <?php foreach ($messages as $msg): ?>
                <li>
                    <div class="msg-date">Sent on: <?= htmlspecialchars($msg['created_at']) ?></div>
                    <div class="msg-text"><?= nl2br(htmlspecialchars($msg['message_text'])) ?></div>
                    <div class="msg-reply <?= $msg['reply_text'] ? '' : 'empty' ?>">
                        Reply: <?= $msg['reply_text'] ? nl2br(htmlspecialchars($msg['reply_text'])) : "<em>No reply yet</em>" ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<?php include 'client_footer.php'; ?>

</body>
</html>
