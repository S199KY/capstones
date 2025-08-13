<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php'; // your DB connection file

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $site_name = trim($_POST['site_name'] ?? '');
    $site_description = trim($_POST['site_description'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $footer_text = trim($_POST['footer_text'] ?? '');
    $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;

    // Handle logo upload if any
    $logo_path = null;
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/site_logo/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileTmpPath = $_FILES['site_logo']['tmp_name'];
        $fileName = basename($_FILES['site_logo']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg'];

        if (in_array($ext, $allowed)) {
            $newFileName = 'logo.' . $ext; // always overwrite existing logo with this name
            $destPath = $uploadDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $logo_path = $destPath;
            } else {
                $error = "Error uploading the logo.";
            }
        } else {
            $error = "Invalid logo file type. Allowed: " . implode(', ', $allowed);
        }
    }

    // Update DB
    if (!isset($error)) {
        // If a new logo uploaded, update logo_path, else keep old one
        if ($logo_path) {
            $sql = "UPDATE site_settings SET 
                site_name = ?, 
                site_description = ?, 
                contact_email = ?, 
                footer_text = ?, 
                maintenance_mode = ?, 
                logo_path = ? 
                WHERE id = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssiss", $site_name, $site_description, $contact_email, $footer_text, $maintenance_mode, $logo_path);
        } else {
            $sql = "UPDATE site_settings SET 
                site_name = ?, 
                site_description = ?, 
                contact_email = ?, 
                footer_text = ?, 
                maintenance_mode = ? 
                WHERE id = 1";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssii", $site_name, $site_description, $contact_email, $footer_text, $maintenance_mode);
        }
        if ($stmt->execute()) {
            $success = "Settings updated successfully.";
        } else {
            $error = "Database error: " . $conn->error;
        }
        $stmt->close();
    }
}

// Fetch current settings
$sql = "SELECT * FROM site_settings WHERE id = 1";
$result = $conn->query($sql);
$settings = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Site Settings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h2>Site Settings</h2>
    <?php if (!empty($success)) : ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="site_name" class="form-label">Site Name</label>
            <input type="text" class="form-control" id="site_name" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="site_description" class="form-label">Site Description</label>
            <textarea class="form-control" id="site_description" name="site_description" rows="3"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label for="contact_email" class="form-label">Contact Email</label>
            <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label for="footer_text" class="form-label">Footer Text</label>
            <input type="text" class="form-control" id="footer_text" name="footer_text" value="<?= htmlspecialchars($settings['footer_text'] ?? '') ?>">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="maintenance_mode" name="maintenance_mode" <?= (!empty($settings['maintenance_mode']) ? 'checked' : '') ?>>
            <label class="form-check-label" for="maintenance_mode">Maintenance Mode</label>
        </div>

        <div class="mb-3">
            <label for="site_logo" class="form-label">Site Logo (Upload new to replace)</label><br>
            <?php if (!empty($settings['logo_path']) && file_exists($settings['logo_path'])): ?>
                <img src="<?= htmlspecialchars($settings['logo_path']) ?>" alt="Site Logo" style="max-height:100px; margin-bottom:10px;"><br>
            <?php endif; ?>
            <input type="file" id="site_logo" name="site_logo" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>
</body>
</html>
