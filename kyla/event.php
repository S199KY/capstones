<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit();
}

include 'db_connect.php';

// Function to upload images safely
function uploadImage($file, $upload_dir) {
    $image_name = time() . '_' . basename($file['name']);
    $target_file = $upload_dir . $image_name;
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $image_name;
    }
    return null;
}

// Handle Add Event
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $event_name = trim($_POST['event_name']);
    $description = trim($_POST['description']);
    $upload_dir = 'uploads/events/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Main image upload
    $main_image = null;
    if (!empty($_FILES['image']['name'])) {
        $main_image = uploadImage($_FILES['image'], $upload_dir);
    }

    $stmt = $conn->prepare("INSERT INTO events (event_name, description, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $event_name, $description, $main_image);
    $stmt->execute();
    $event_id = $stmt->insert_id;
    $stmt->close();

    // Additional images upload (multiple)
    if (!empty($_FILES['additional_images']['name'][0])) {
        foreach ($_FILES['additional_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['additional_images']['error'][$key] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $_FILES['additional_images']['name'][$key],
                    'tmp_name' => $tmp_name,
                    'error' => $_FILES['additional_images']['error'][$key],
                ];
                $img_name = uploadImage($file, $upload_dir);
                if ($img_name) {
                    $stmt_img = $conn->prepare("INSERT INTO event_images (event_id, image) VALUES (?, ?)");
                    $stmt_img->bind_param("is", $event_id, $img_name);
                    $stmt_img->execute();
                    $stmt_img->close();
                }
            }
        }
    }

    header("Location: event.php");
    exit();
}

// Handle Edit Event
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $event_id = intval($_POST['event_id']);
    $event_name = trim($_POST['event_name']);
    $description = trim($_POST['description']);
    $upload_dir = 'uploads/events/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Get current main image
    $res = $conn->prepare("SELECT image FROM events WHERE event_id = ?");
    $res->bind_param("i", $event_id);
    $res->execute();
    $res_result = $res->get_result();
    $row = $res_result->fetch_assoc();
    $current_main_image = $row['image'] ?? null;
    $res->close();

    // If new main image uploaded, replace old one
    if (!empty($_FILES['image']['name'])) {
        $new_image = uploadImage($_FILES['image'], $upload_dir);
        if ($new_image) {
            // Delete old main image
            if ($current_main_image && file_exists($upload_dir . $current_main_image)) {
                unlink($upload_dir . $current_main_image);
            }
            $current_main_image = $new_image;
        }
    }

    $stmt = $conn->prepare("UPDATE events SET event_name = ?, description = ?, image = ? WHERE event_id = ?");
    $stmt->bind_param("sssi", $event_name, $description, $current_main_image, $event_id);
    $stmt->execute();
    $stmt->close();

    // Additional images upload (multiple) - add new images only
    if (!empty($_FILES['additional_images']['name'][0])) {
        foreach ($_FILES['additional_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['additional_images']['error'][$key] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $_FILES['additional_images']['name'][$key],
                    'tmp_name' => $tmp_name,
                    'error' => $_FILES['additional_images']['error'][$key],
                ];
                $img_name = uploadImage($file, $upload_dir);
                if ($img_name) {
                    $stmt_img = $conn->prepare("INSERT INTO event_images (event_id, image) VALUES (?, ?)");
                    $stmt_img->bind_param("is", $event_id, $img_name);
                    $stmt_img->execute();
                    $stmt_img->close();
                }
            }
        }
    }

    header("Location: event.php");
    exit();
}

// Handle Delete Event
if (isset($_GET['delete'])) {
    $event_id = intval($_GET['delete']);
    $upload_dir = 'uploads/events/';

    // Delete main image
    $res = $conn->prepare("SELECT image FROM events WHERE event_id = ?");
    $res->bind_param("i", $event_id);
    $res->execute();
    $res_result = $res->get_result();
    $row = $res_result->fetch_assoc();
    $main_img = $row['image'] ?? null;
    $res->close();
    if ($main_img && file_exists($upload_dir . $main_img)) {
        unlink($upload_dir . $main_img);
    }

    // Delete additional images
    $res_imgs = $conn->prepare("SELECT image FROM event_images WHERE event_id = ?");
    $res_imgs->bind_param("i", $event_id);
    $res_imgs->execute();
    $res_imgs_result = $res_imgs->get_result();
    while ($img_row = $res_imgs_result->fetch_assoc()) {
        $img_file = $img_row['image'];
        if ($img_file && file_exists($upload_dir . $img_file)) {
            unlink($upload_dir . $img_file);
        }
    }
    $res_imgs->close();

    // Delete additional images records
    $stmt_del_imgs = $conn->prepare("DELETE FROM event_images WHERE event_id = ?");
    $stmt_del_imgs->bind_param("i", $event_id);
    $stmt_del_imgs->execute();
    $stmt_del_imgs->close();

    // Delete event record
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->close();

    header("Location: event.php");
    exit();
}

// Fetch all events
$result = $conn->query("SELECT * FROM events ORDER BY event_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Events - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: url('bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Georgia, serif;
            color: #3e2e1e;
        }
        .content {
            margin-left: 240px;
            padding: 30px;
            background: rgba(255, 248, 240, 0.95);
            min-height: 100vh;
        }
        h2 { margin-bottom: 30px; color: #5a3e1e; }
        .btn-success { background-color: #b6a37f; border: none; color: #3e2e1e; }
        .btn-success:hover { background-color: #8b6b45; color: white; }
        .btn-primary { background-color: #b6a37f; border: none; color: #3e2e1e; }
        .btn-primary:hover { background-color: #8b6b45; color: white; }
        .btn-danger { background-color: #e4d7be; color: #3e2e1e; border: none; }
        .btn-danger:hover { background-color: #cbbf9a; color: #3e2e1e; }
        table.table { color: #3e2e1e; }
        thead.table-dark { background-color: #5a3e1e !important; color: #f7f0e8 !important; }
        table img { max-width: 100px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <h2>Manage Events</h2>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">
        <i class="bi bi-plus-circle"></i> Add New Event
    </button>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($event = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $event['event_id'] ?></td>
                    <td><?= htmlspecialchars($event['event_name']) ?></td>
                    <td><?= nl2br(htmlspecialchars($event['description'])) ?></td>
                    <td>
                        <?php if ($event['image']): ?>
                            <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" alt="Event Image" />
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button 
                                class="btn btn-primary btn-sm editBtn" 
                                data-id="<?= $event['event_id'] ?>"
                                data-name="<?= htmlspecialchars($event['event_name'], ENT_QUOTES) ?>"
                                data-description="<?= htmlspecialchars($event['description'], ENT_QUOTES) ?>"
                                data-image="<?= htmlspecialchars($event['image'], ENT_QUOTES) ?>"
                            >
                                <i class="bi bi-pencil-fill"></i> Edit
                            </button>
                            <a href="event.php?delete=<?= $event['event_id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Delete this event?');">
                                <i class="bi bi-trash-fill"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows === 0): ?>
                <tr><td colspan="5" class="text-center">No events found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" enctype="multipart/form-data" class="modal-content" novalidate>
      <input type="hidden" name="action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addEventLabel">Add New Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="event_name" class="form-label">Event Name</label>
              <input type="text" class="form-control" name="event_name" id="event_name" required>
          </div>
          <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
          </div>
          <div class="mb-3">
              <label for="image" class="form-label">Main Event Image</label>
              <input type="file" class="form-control" name="image" id="image" accept="image/*" >
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success">Add Event</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Event Modal -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" enctype="multipart/form-data" class="modal-content" novalidate>
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="event_id" id="edit_event_id">
      <div class="modal-header">
        <h5 class="modal-title" id="editEventLabel">Edit Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-3">
              <label for="edit_event_name" class="form-label">Event Name</label>
              <input type="text" class="form-control" name="event_name" id="edit_event_name" required>
          </div>
          <div class="mb-3">
              <label for="edit_description" class="form-label">Description</label>
              <textarea class="form-control" name="description" id="edit_description" rows="3" required></textarea>
          </div>
          <div class="mb-3">
              <label for="image" class="form-label">Replace Main Event Image (leave empty to keep current)</label>
              <input type="file" class="form-control" name="image" id="edit_image" accept="image/*" >
              <div id="currentImagePreview" class="mt-2"></div>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Event</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.editBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const description = btn.getAttribute('data-description');
            const image = btn.getAttribute('data-image');

            document.getElementById('edit_event_id').value = id;
            document.getElementById('edit_event_name').value = name;
            document.getElementById('edit_description').value = description;

            const editModal = new bootstrap.Modal(document.getElementById('editEventModal'));
            editModal.show();
        });
    });
</script>

</body>
</html>
