<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Handle reply submission (simulate AI-generated reply)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message_id'])) {
    $message_id = intval($_POST['message_id']);

    // For demo, generate a simple AI reply (replace with real AI API if desired)
    $stmt = $conn->prepare("SELECT message_text FROM messages WHERE message_id = ?");
    $stmt->bind_param('i', $message_id);
    $stmt->execute();
    $stmt->bind_result($original_message);
    $stmt->fetch();
    $stmt->close();

    $ai_reply = "Thank you for your message. We have received it and will get back to you shortly.";

    // Update reply and mark as read
    $stmt = $conn->prepare("UPDATE messages SET reply_text = ?, is_read = TRUE WHERE message_id = ?");
    $stmt->bind_param('si', $ai_reply, $message_id);
    $stmt->execute();
    $stmt->close();

    $reply_sent = true;
}

// Fetch unread messages first then read ones, newest first
$result = $conn->query("SELECT message_id, sender_type, sender_id, guest_name, guest_email, guest_address, message_text, reply_text, is_read, created_at FROM messages ORDER BY is_read ASC, created_at DESC");

$messages = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Notifications & Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        /* Background and font styling same as Manage Users */
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
        }

        /* Sidebar leaves space on left */
        .content {
            margin-left: 240px;
            padding: 30px;
            background: rgba(255, 248, 240, 0.95);
            min-height: 100vh;
        }

        h2 {
            margin-bottom: 30px;
            color: #5a3e1e;
        }

        /* Buttons styled to fit color scheme */
        .btn-success {
            background-color: #b6a37f;
            border: none;
            color: #3e2e1e;
        }
        .btn-success:hover {
            background-color: #8b6b45;
            color: white;
        }

        /* Table style adjustments */
        table.table {
            color: #3e2e1e;
        }
        thead.table-dark {
            background-color: #5a3e1e !important;
            color: #f7f0e8 !important;
        }

        /* Highlight unread message rows */
        tr.unread {
            background-color: #fffae6;
        }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <h2>Admin Notifications & Messages</h2>

    <?php if (isset($reply_sent) && $reply_sent): ?>
        <div class="alert alert-success" role="alert">
            Reply sent successfully.
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Sender</th>
                <th>Email</th>
                <th>Address</th>
                <th>Message</th>
                <th>Reply</th>
                <th>Received At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr class="<?= !$msg['is_read'] ? 'unread' : '' ?>">
                <td><?= $msg['message_id'] ?></td>
                <td>
                    <?= $msg['sender_type'] === 'guest' ? htmlspecialchars($msg['guest_name']) : "Client ID: " . intval($msg['sender_id']) ?>
                </td>
                <td><?= $msg['sender_type'] === 'guest' ? htmlspecialchars($msg['guest_email']) : "-" ?></td>
                <td><?= $msg['sender_type'] === 'guest' ? htmlspecialchars($msg['guest_address']) : "-" ?></td>
                <td><?= nl2br(htmlspecialchars($msg['message_text'])) ?></td>
                <td><?= $msg['reply_text'] ? nl2br(htmlspecialchars($msg['reply_text'])) : '<em>No reply</em>' ?></td>
                <td><?= $msg['created_at'] ?></td>
                <td>
                    <?php if (!$msg['reply_text']): ?>
                    <form method="POST" style="margin:0;">
                        <input type="hidden" name="message_id" value="<?= $msg['message_id'] ?>">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-chat-dots-fill"></i> Send AI Reply
                        </button>
                    </form>
                    <?php else: ?>
                        <span class="text-muted"><i class="bi bi-check-circle-fill"></i> Replied</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
